--
-- PostgreSQL database dump
--

-- Dumped from database version 15.13 (Debian 15.13-0+deb12u1)
-- Dumped by pg_dump version 15.13 (Debian 15.13-0+deb12u1)

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

--
-- Name: progettonegozi; Type: SCHEMA; Schema: -; Owner: -
--

CREATE SCHEMA progettonegozi;


--
-- Name: aggiorna_inserisci_carrello(uuid, character, character, integer); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.aggiorna_inserisci_carrello(uuid, character, character, integer) RETURNS boolean
    LANGUAGE plpgsql
    AS $_$
begin
    perform *
    from carrello
    where cliente = $1 and negozio = $2 and prodotto = $3;
    
    if found then
        update carrello set pezzi = pezzi + $4 where cliente = $1 and negozio = $2 and prodotto = $3;
    else
        insert into carrello (cliente, negozio, prodotto, pezzi) values ($1, $2, $3, $4);
    end if;

    return true;

end;
$_$;


--
-- Name: aggiorna_punti_ordini_aggiornamento_function(); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.aggiorna_punti_ordini_aggiornamento_function() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
declare 
    puntiPrima numeric;
    puntiOra numeric;
    idcliente cliente.id%TYPE; 
begin
    if new.prezzo_totale <> old.prezzo_totale then
        puntiPrima := floor(old.prezzo_totale);
        puntiOra := floor(new.prezzo_totale);

        if puntiOra = puntiPrima then
            return new;
        end if;

        select o.cliente into idcliente
        from ordine o inner join dettaglio d on o.codice = d.ordine
        where o.codice = new.ordine; 

        perform * 
        from tessera t 
        where cliente = idcliente;
        if found then
            update tessera set punti = punti + (puntiOra - puntiPrima) where cliente = idcliente;
        end if;
    end if;
    return new; 
end;
$$;


--
-- Name: aggiorna_punti_ordini_inserimento_function(); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.aggiorna_punti_ordini_inserimento_function() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
declare
    idcliente cliente.id%TYPE; 
begin
    select o.cliente into idcliente
    from ordine o inner join dettaglio d on o.codice = d.ordine
    where o.codice = new.ordine; 

    perform * 
    from tessera t 
    where cliente = idcliente;
    if found then
        update tessera set punti = punti + floor(new.prezzo_totale) where cliente = idcliente;
    end if;
    return new;
end;
$$;


--
-- Name: aggiornamento_inventario_function(); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.aggiornamento_inventario_function() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
declare 
    r record;
    scontoOrdine ordine.sconto%TYPE; 
    totScontato ordine.totale_scontato%TYPE; 
    scontoApplicabile numeric(8,2); 
begin

    select pezzi, p.nome as nome_prod, n.via_civico, n.citta  into r
    from inventario i inner join prodotto p on p.codice = i.prodotto inner join negozio n on n.codice = i.negozio
    where prodotto = new.prodotto and negozio = new.negozio;

    if found then
        if r.pezzi >= new.pezzi then 
            update inventario set pezzi = pezzi - new.pezzi where negozio = new.negozio and prodotto = new.prodotto;
        else
            raise exception 'Impossibile completare questa operazione: il negozio in %, % non ha un numero di pezzi sufficiente del prodotto %', r.via_civico, r.citta, r.nome_prod; 
            return null;
        end if;
    else    
        raise exception 'Impossibile completare questa operazione: il negozio in %, % non ha il prodotto % nel suo inventario in questo momento', r.via_civico, r.citta, r.nome_prod;
        return null;
    end if;

    -- ora devo controllare se l'ordine ha uno sconto, se sì aggiornare il prezzo, solo se il totale scontato non supera i 100
    -- euro. 

    select sconto, totale_scontato into scontoOrdine, totScontato
    from ordine 
    where codice = new.ordine;

    if scontoOrdine = 0 then 
        return new;
    else
        scontoApplicabile := (new.prezzo_totale / 100.0) * scontoOrdine;
        if 100 - totScontato >= scontoApplicabile then
            update ordine set totale_scontato = totale_scontato + scontoApplicabile where codice = new.ordine;
            new.prezzo_totale := new.prezzo_totale - scontoApplicabile; 
            return new;
        else
            -- Non si può scontare più di 100 euro l'intero ordine, sconto quello che si può al massimo:
            update ordine set totale_scontato = 100 where codice = new.ordine;
            new.prezzo_totale := new.prezzo_totale - (100 - totScontato);
            return new;
        end if;
    end if;


    return new; 
end;
$$;


--
-- Name: aggiornamento_magazzino_fornitori_function(); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.aggiornamento_magazzino_fornitori_function() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
declare
    pezziDisponibili magazzino.pezzi%TYPE;
begin 

    select pezzi into pezziDisponibili
    from magazzino
    where prodotto = new.prodotto and fornitore = new.fornitore;

    if found then
        if pezziDisponibili < new.pezzi then
            raise info 'Il fornitore selezionato non ha abbastanza pezzi del prodotto scelto';
            return null;
        end if;
        update magazzino set pezzi = pezzi - new.pezzi where fornitore = new.fornitore and prodotto = new.prodotto;
        -- ora devo aggiungere anche i prodotti al negozio
        perform *
        from inventario 
        where negozio = new.negozio and prodotto = new.prodotto; 
        if not found then
            -- se non c'è di default metto come prezzo quello di acquisto, poi sarà il manager a cambiarlo
            insert into inventario (prodotto, negozio, prezzo, pezzi) values (new.prodotto, new.negozio, new.totale / new.pezzi, new.pezzi); 
        else
            update inventario set pezzi = pezzi + new.pezzi where negozio = new.negozio and prodotto = new.prodotto;
        end if;
    else
        raise info 'Il fornitore selezionato non dispone al momento del prodotto scelto';
        return null;
    end if;

    return new;
end;
$$;


--
-- Name: inserimento_sconto_ordine_function(); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.inserimento_sconto_ordine_function() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
declare 
    datogliere numeric;
    puntitc integer;
begin
    if new.sconto <> 0 then

        select t.punti into puntitc
        from tessera t
        where t.cliente = new.cliente;

        if not found then
            raise info 'Impossibile applicare uno sconto sulla spesa di un cliente che non possiede una tessera';
            return null;
        end if;

        if new.sconto = 5 then
            datogliere := 100;
        elsif new.sconto = 15 then
            datogliere := 200;
        elsif new.sconto = 30 then
            datogliere := 300;
        end if;

        if puntitc < datogliere then 
            raise info 'Impossibile applicare tale sconto. Punti sulla tessera del cliente insufficienti';
            return null;
        end if;

        update tessera set punti = punti - datogliere where cliente = new.cliente; 
    end if;
    return new; 
end;
$$;


--
-- Name: lista_tesserati_negozio(character); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.lista_tesserati_negozio(character) RETURNS TABLE(id uuid, cf character, nome character varying, cognome character varying, via_civico character varying, citta character varying, username character varying)
    LANGUAGE plpgsql
    AS $_$ 
begin
    return query
        select c.*, u.username
        from negozio n 
        inner join tessera t on n.codice = t.negozio 
        inner join cliente c on t.cliente = c.id 
        left join utente u on c.id = u.cliente
        where lower(n.codice) = lower($1)
        order by c.cognome, c.nome;
end;
$_$;


SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: utente; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.utente (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    username character varying(32) NOT NULL,
    password text NOT NULL,
    disabilitato boolean DEFAULT false NOT NULL,
    cliente uuid
);


--
-- Name: login(character varying, text); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.login(character varying, text) RETURNS progettonegozi.utente
    LANGUAGE plpgsql
    AS $_$
declare
    record utente;
begin
    select * into record
    from utente
    where username = $1 and password = crypt($2, password); 

    return record; 
end;
$_$;


--
-- Name: ordine_negozio_prodotto_fornitore(character, character, integer); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.ordine_negozio_prodotto_fornitore(character, character, integer) RETURNS void
    LANGUAGE plpgsql
    AS $_$
declare
    fornitoreFattura magazzino.fornitore%TYPE;
    prezzoProdotto magazzino.prezzo%TYPE;
begin 
    if $3 <= 0 then
        raise exception 'Impossibile piazzare un ordine da parte di un negozio verso un fornitore per un prodotto in quantità nulla o negativa';
        return;
    end if;

    select m.fornitore, m.prezzo into fornitoreFattura, prezzoProdotto
    from magazzino m inner join fornitore f on m.fornitore = f.piva
    where prodotto = $2 and pezzi >= $3 and f.attivo = true
    order by prezzo asc
    limit 1; 

    if not found then 
        raise exception 'Non sono presenti fornitori che al momento hanno disponibilità a sufficienza del prodotto richiesto';
        return;
    end if;

    insert into fattura (negozio, fornitore, prodotto, dataora, pezzi, totale, data_consegna)
    values ($1, fornitoreFattura, $2, now()::timestamp, $3, prezzoProdotto * $3, now()::date + 5);

end;
$_$;


--
-- Name: ordine_utente_carrello(uuid, integer); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.ordine_utente_carrello(uuid, integer) RETURNS boolean
    LANGUAGE plpgsql
    AS $_$
declare
    citta_cliente cliente.citta%TYPE;
    via_cliente cliente.via_civico%TYPE;
    codice_ordine ordine.codice%TYPE;
    r record;
begin

    select citta, via_civico into citta_cliente, via_cliente
    from cliente
    where id = $1;

    if not found then
        raise exception 'Cliente passato come parametro non esistente';
        return false;
    end if;

    -- controllo se il carrello è vuoto
    perform 1
    from carrello 
    where cliente = $1;
    
    if not found then
        raise exception 'Il cliente non ha nulla nel carrello';
        return false;
    end if;

    insert into ordine(citta, via_civico, data_ordine, data_consegna, sconto, cliente) 
    values (citta_cliente, via_cliente, NOW()::date, NOW()::date + 5, $2, $1) returning codice into codice_ordine;

    if codice_ordine is null then
        raise exception 'Valore dello sconto non valido';
        return false;
    end if; 

    for r in
        select c.negozio, c.prodotto, c.pezzi, i.prezzo
        from carrello c inner join inventario i on 
        c.negozio = i.negozio and c.prodotto = i.prodotto
        where cliente = $1
    loop
        insert into dettaglio(ordine, negozio, prodotto, prezzo_totale, pezzi) values
        (codice_ordine, r.negozio, r.prodotto, r.pezzi * r.prezzo, r.pezzi); 
    end loop;

    delete from carrello where cliente = $1;

    return true; 
end;
$_$;


--
-- Name: ordine_utente_carrello(uuid, integer, date); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.ordine_utente_carrello(uuid, integer, date) RETURNS boolean
    LANGUAGE plpgsql
    AS $_$
declare
    citta_cliente cliente.citta%TYPE;
    via_cliente cliente.via_civico%TYPE;
    codice_ordine ordine.codice%TYPE;
    r record;
    data_consegna_cliente date;

begin

    if $3 is null then
        data_consegna_cliente := now()::date + 5;
    else
        data_consegna_cliente := $3;
    end if;

    select citta, via_civico into citta_cliente, via_cliente
    from cliente
    where id = $1;

    if not found then
        raise exception 'Cliente passato come parametro non esistente';
        return false;
    end if;

    -- controllo se il carrello è vuoto
    perform 1
    from carrello 
    where cliente = $1;
    
    if not found then
        raise exception 'Il cliente non ha nulla nel carrello';
        return false;
    end if;

    insert into ordine(citta, via_civico, data_ordine, data_consegna, sconto, cliente) 
    values (citta_cliente, via_cliente, now()::date, data_consegna_cliente, $2, $1) returning codice into codice_ordine;

    if codice_ordine is null then
        raise exception 'Valore dello sconto non valido';
        return false;
    end if; 

    for r in
        select c.negozio, c.prodotto, c.pezzi, i.prezzo
        from carrello c inner join inventario i on 
        c.negozio = i.negozio and c.prodotto = i.prodotto
        where cliente = $1
    loop
        insert into dettaglio(ordine, negozio, prodotto, prezzo_totale, pezzi) values
        (codice_ordine, r.negozio, r.prodotto, r.pezzi * r.prezzo, r.pezzi); 
    end loop;

    delete from carrello where cliente = $1;

    return true; 
end;
$_$;


--
-- Name: fattura; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.fattura (
    negozio character(6) NOT NULL,
    fornitore character(11) NOT NULL,
    prodotto character(6) NOT NULL,
    dataora timestamp without time zone NOT NULL,
    pezzi integer NOT NULL,
    totale numeric(10,2) NOT NULL,
    data_consegna date DEFAULT CURRENT_DATE NOT NULL,
    numero integer NOT NULL,
    CONSTRAINT fattura_pezzi_check CHECK ((pezzi > 0)),
    CONSTRAINT fattura_totale_check CHECK ((totale >= (0)::numeric))
);


--
-- Name: ordini_fornitore(character); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.ordini_fornitore(character) RETURNS SETOF progettonegozi.fattura
    LANGUAGE plpgsql
    AS $_$
    declare record fattura%ROWTYPE;
begin
    for record in
        select *
        from fattura f 
        where lower(f.fornitore) = lower($1)
        order by dataora desc
    loop
        return next record;
    end loop;
    return;
end;
$_$;


--
-- Name: punti_tessera(uuid); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.punti_tessera(uuid) RETURNS integer
    LANGUAGE plpgsql
    AS $_$
declare puntiTessera tessera.punti%TYPE;
begin

    select punti into puntiTessera 
    from tessera
    where cliente = $1;

    if not found then
        return -1;
    end if;

    return puntiTessera;
end;
$_$;


--
-- Name: refresh_aggiornamento_negozio_function(); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.refresh_aggiornamento_negozio_function() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
begin
    if old.attivo <> new.attivo then
        refresh materialized view tessere_negozi_chiusi;
    end if;
    return new;

end;
$$;


--
-- Name: refresh_azioni_tessera_function(); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.refresh_azioni_tessera_function() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
declare 
    attivoYN negozio.attivo%TYPE; 
    app negozio.attivo%TYPE;
begin

    if TG_OP = 'INSERT' then
        select attivo into attivoYN
        from negozio
        where codice = new.negozio;
    elsif TG_OP = 'DELETE' then
        select attivo into attivoYN
        from negozio
        where codice = old.negozio;
    else -- update

        if new.negozio = old.negozio then
            select attivo into attivoYN
            from negozio
            where codice = old.negozio;   
        else
            -- se il negozio non è lo stesso allora controllo se uno dei due non è attivo. In questo caso bisogna refreshare la mat view
            select attivo into app
            from negozio
            where codice = old.negozio;  

            select attivo into attivoYN
            from negozio
            where codice = new.negozio; 

            attivoYN := app and attivoYN;

        end if;
    end if;

    if not attivoYN then
        refresh materialized view tessere_negozi_chiusi;
    end if;
    return null; 
end;
$$;


--
-- Name: soft_delete_fornitore_function(); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.soft_delete_fornitore_function() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
begin
    if old.attivo = true then
        update fornitore set attivo = false where piva = old.piva;
    end if;
    return null; 
end;
$$;


--
-- Name: soft_delete_negozio_function(); Type: FUNCTION; Schema: progettonegozi; Owner: -
--

CREATE FUNCTION progettonegozi.soft_delete_negozio_function() RETURNS trigger
    LANGUAGE plpgsql
    AS $$
begin

    if old.attivo = true then
        update negozio set attivo = false where codice = old.codice;
    end if;
    return null; 
end;
$$;


--
-- Name: carrello; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.carrello (
    cliente uuid NOT NULL,
    negozio character(6) NOT NULL,
    prodotto character(6) NOT NULL,
    pezzi integer NOT NULL,
    CONSTRAINT carrello_pezzi_check CHECK ((pezzi > 0))
);


--
-- Name: categoria; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.categoria (
    codice character(4) NOT NULL,
    nome character varying(30) NOT NULL,
    CONSTRAINT categoria_codice_check CHECK ((codice ~ '^C[A-Z0-9]{3}'::text))
);


--
-- Name: classificazione; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.classificazione (
    prodotto character(6) NOT NULL,
    categoria character(4) NOT NULL
);


--
-- Name: cliente; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.cliente (
    id uuid DEFAULT gen_random_uuid() NOT NULL,
    cf character(16),
    nome character varying(30) NOT NULL,
    cognome character varying(30) NOT NULL,
    via_civico character varying(100) NOT NULL,
    citta character varying(30) NOT NULL
);


--
-- Name: negozio; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.negozio (
    codice character(6) NOT NULL,
    via_civico character varying(100) NOT NULL,
    citta character varying(30) NOT NULL,
    attivo boolean DEFAULT true NOT NULL,
    responsabile character varying(50) NOT NULL,
    email character varying(50) DEFAULT 'negozio@shopchain.com'::character varying NOT NULL,
    CONSTRAINT email_negozio_check_regex CHECK (((email)::text ~ '^[a-zA-Z0-9._%-]+@shopchain\.com$'::text)),
    CONSTRAINT negozio_codice_check CHECK ((codice ~ '^N[0-9]{4}[A-Z]'::text))
);


--
-- Name: tessera; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.tessera (
    cliente uuid NOT NULL,
    data_richiesta date NOT NULL,
    punti integer NOT NULL,
    negozio character(6) NOT NULL,
    CONSTRAINT tessera_punti_check CHECK ((punti >= 0))
);


--
-- Name: clienti_sopra_300_punti; Type: VIEW; Schema: progettonegozi; Owner: -
--

CREATE VIEW progettonegozi.clienti_sopra_300_punti AS
 SELECT c.id,
    c.cf,
    c.nome,
    c.cognome,
    c.via_civico,
    c.citta,
    t.punti,
    t.data_richiesta,
    n.via_civico AS vianegozio,
    n.citta AS cittanegozio,
    n.attivo
   FROM ((progettonegozi.tessera t
     JOIN progettonegozi.cliente c ON ((t.cliente = c.id)))
     JOIN progettonegozi.negozio n ON ((t.negozio = n.codice)))
  WHERE (t.punti > 300);


--
-- Name: dettaglio; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.dettaglio (
    ordine integer NOT NULL,
    negozio character(6) NOT NULL,
    prodotto character(6) NOT NULL,
    prezzo_totale numeric(8,2) NOT NULL,
    pezzi integer NOT NULL,
    CONSTRAINT dettaglio_pezzi_check CHECK ((pezzi > 0)),
    CONSTRAINT dettaglio_prezzo_totale_check CHECK ((prezzo_totale >= (0)::numeric))
);


--
-- Name: fattura_numero_seq; Type: SEQUENCE; Schema: progettonegozi; Owner: -
--

ALTER TABLE progettonegozi.fattura ALTER COLUMN numero ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME progettonegozi.fattura_numero_seq
    START WITH 1000
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: fornitore; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.fornitore (
    piva character(11) NOT NULL,
    citta character varying(30) NOT NULL,
    via_civico character varying(100) NOT NULL,
    nome character varying(50) NOT NULL,
    email character varying(50) NOT NULL,
    attivo boolean DEFAULT true NOT NULL
);


--
-- Name: giorno; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.giorno (
    giorno integer NOT NULL,
    CONSTRAINT giorno_giorno_check CHECK ((giorno = ANY (ARRAY[0, 1, 2, 3, 4, 5, 6])))
);


--
-- Name: inventario; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.inventario (
    prodotto character(6) NOT NULL,
    negozio character(6) NOT NULL,
    prezzo numeric(8,2) NOT NULL,
    pezzi integer NOT NULL,
    CONSTRAINT inventario_pezzi_check CHECK ((pezzi >= 0)),
    CONSTRAINT inventario_prezzo_check CHECK ((prezzo >= (0)::numeric))
);


--
-- Name: magazzino; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.magazzino (
    prodotto character(6) NOT NULL,
    fornitore character(11) NOT NULL,
    prezzo numeric(8,2) NOT NULL,
    pezzi integer NOT NULL,
    CONSTRAINT magazzino_pezzi_check CHECK ((pezzi >= 0)),
    CONSTRAINT magazzino_prezzo_check CHECK ((prezzo >= (0)::numeric))
);


--
-- Name: orario; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.orario (
    negozio character(6) NOT NULL,
    giorno integer NOT NULL,
    apertura time(0) without time zone NOT NULL,
    chiusura time(0) without time zone NOT NULL,
    CONSTRAINT orario_check CHECK ((chiusura > apertura))
);


--
-- Name: ordine; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.ordine (
    codice integer NOT NULL,
    citta character varying(30) NOT NULL,
    via_civico character varying(100) NOT NULL,
    data_ordine date NOT NULL,
    data_consegna date NOT NULL,
    sconto integer NOT NULL,
    cliente uuid NOT NULL,
    totale_scontato numeric(6,2) DEFAULT 0 NOT NULL,
    CONSTRAINT check_sconto_totale_scontato CHECK (((sconto <> 0) OR (totale_scontato = (0)::numeric))),
    CONSTRAINT check_totale_scontato CHECK (((totale_scontato >= (0)::numeric) AND (totale_scontato <= (100)::numeric))),
    CONSTRAINT ordine_sconto_check CHECK ((sconto = ANY (ARRAY[0, 5, 15, 30])))
);


--
-- Name: ordine_codice_seq; Type: SEQUENCE; Schema: progettonegozi; Owner: -
--

ALTER TABLE progettonegozi.ordine ALTER COLUMN codice ADD GENERATED ALWAYS AS IDENTITY (
    SEQUENCE NAME progettonegozi.ordine_codice_seq
    START WITH 1000
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1
);


--
-- Name: prodotto; Type: TABLE; Schema: progettonegozi; Owner: -
--

CREATE TABLE progettonegozi.prodotto (
    codice character(6) NOT NULL,
    nome character varying(30) NOT NULL,
    descrizione text NOT NULL,
    immagine character varying,
    CONSTRAINT prodotto_codice_check CHECK ((codice ~ '^P[A-Z0-9]{5}'::text))
);


--
-- Name: tessere_negozi_chiusi; Type: MATERIALIZED VIEW; Schema: progettonegozi; Owner: -
--

CREATE MATERIALIZED VIEW progettonegozi.tessere_negozi_chiusi AS
 SELECT t.cliente,
    t.data_richiesta,
    t.punti,
    t.negozio
   FROM (progettonegozi.tessera t
     JOIN progettonegozi.negozio n ON ((t.negozio = n.codice)))
  WHERE (n.attivo = false)
  WITH NO DATA;


--
-- Data for Name: carrello; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.carrello (cliente, negozio, prodotto, pezzi) FROM stdin;
f2a0109a-5b9e-43d3-bf9e-eede6e14dc76	N0001A	P675ER	2
84baf374-2b23-4f2c-b4d3-e24084358e28	N0004D	P888CD	1
84baf374-2b23-4f2c-b4d3-e24084358e28	N0002B	P0001A	1
84baf374-2b23-4f2c-b4d3-e24084358e28	N0002B	P5678B	1
84baf374-2b23-4f2c-b4d3-e24084358e28	N0001A	P0002B	2
\.


--
-- Data for Name: categoria; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.categoria (codice, nome) FROM stdin;
C12A	Bevande
C12B	Colazione
C12C	Pasta e riso
C12D	Panetteria
C12E	Dolciumi
C12F	Carne
C12G	Surgelati
C12H	Latte, latticini e uova
C12I	Caffè
C12L	Pesce
C12M	Prodotti in bottiglia
C12N	Verdura fresca
\.


--
-- Data for Name: classificazione; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.classificazione (prodotto, categoria) FROM stdin;
P0002B	C12A
P0001A	C12H
P5678B	C12H
P0002B	C12M
P0003C	C12N
P345OL	C12L
P665PV	C12G
P444JJ	C12A
P444JJ	C12M
P777RU	C12I
P777RU	C12B
P78812	C12B
P675ER	C12E
P78812	C12E
P000PP	C12A
P000PP	C12M
P334RT	C12C
P990II	C12M
P999UU	C12C
P1234A	C12D
P888CD	C12F
\.


--
-- Data for Name: cliente; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.cliente (id, cf, nome, cognome, via_civico, citta) FROM stdin;
dffd60fa-19b1-4118-af27-bfb3059b8a6a	BNCLRA92T41A662Z	Chiara	Bianchi	Via Verdi 2	Torino
0d980cdc-52c9-4812-af21-e21d03c9d224	LCUVRD80A01F205T	Luca	Verdi	Via Golgi 11	Milano
8b37d70c-121c-48e4-8ff7-6fd18bf096d8	SPSGRG98R20F205S	Giorgio	Esposito	Via Roma 12	Milano
815c9f09-9c3d-4b42-8354-b04515c5d5fb	FRRMRC04M11F205D	Marco	Ferrari	Via Genova 76	Milano
fb306306-91d9-48fa-b33e-47189486b9f4	RSSLCU88R47F839W	Lucia	Russo	Corso Cavour 1	Napoli
25fd4e85-cc56-4fc7-b618-8b8e1d2dcc8e	LCURNR04D08L219P	Luca	Ranieri	Via Ancona 14	Torino
e9fc7e32-9cd4-4c62-8653-8681235f3d76	MRACMB94S19F205J	Mario	Colombo	Corso sempione 27	Milano
e1d82f9a-e2e2-442d-91af-02825861f89e	RSSMTT01S16L682W	Matteo	Rossoni	Via dei mille 45	Varese
942b6c5f-e3e8-4478-888f-f24282b3ef40	LNZMTT80A01F205Y	Matteo	Lanzi	Via Pitteri 45	Milano
80473f97-19ee-4fd3-9376-eb26949370ea	GLLGNN05S08F205Z	Giovanni	Gallo	Via Alcide de Gasperi 88	Milano
1b05a010-d123-4c4a-a586-dc0fad3f6062	FNTSRA98M50L219B	Sara	Fontana	Via della scienza 15	Torino
f2a0109a-5b9e-43d3-bf9e-eede6e14dc76	RMNFNC03P04F839B	Francesco	Raimondo	Via Loreto 15	Napoli
84baf374-2b23-4f2c-b4d3-e24084358e28	RSSMRA85M01H501Z	Mario	Rossi	Via Ludovico il Moro 15	Milano
4a161ef2-e3f1-4c9d-aa18-3ce3b0490549	VRDGNN98H06F205B	Giovanni	Verdi	Via amendola 15	Milano
\.


--
-- Data for Name: dettaglio; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.dettaglio (ordine, negozio, prodotto, prezzo_totale, pezzi) FROM stdin;
1000	N0001A	P1234A	3.00	2
1002	N0001A	P1234A	20.15	13
1001	N0001A	P1234A	36.96	21
1001	N0001A	P5678B	68.51	31
1037	N0001A	P1234A	31.50	21
1034	N0002B	P5678B	19.95	21
1046	N0002B	P5678B	0.95	1
1047	N0001A	P1234A	1.50	1
1047	N0002B	P5678B	1.00	1
1048	N0001A	P0003C	2.67	3
1051	N0001A	P1234A	33.00	22
1051	N0002B	P5678B	4.00	4
1052	N0001A	P0002B	4.17	3
1052	N0001A	P0003C	2.67	3
1053	N0001A	P0002B	4.17	3
1054	N0001A	P0002B	3.96	3
1054	N0002B	P5678B	2.85	3
1055	N0001A	P1234A	6.37	5
1061	N0002B	P1234A	1.49	1
1069	N0002B	P1234A	1.49	1
1070	N0001A	P0002B	1.39	1
1071	N0002B	P5678B	1.00	1
1079	N0002B	P1234A	1.49	1
1080	N0001A	P1234A	4.50	3
1081	N0001A	P1234A	1.50	1
1081	N0001A	P0003C	0.89	1
1082	N0002B	P5678B	0.85	1
1082	N0001A	P0002B	1.18	1
1082	N0001A	P1234A	1.27	1
1037	N0001A	P0001A	20.00	12
1034	N0001A	P0001A	95.00	50
1042	N0002B	P0001A	4.80	6
1042	N0001A	P0001A	16.50	11
1046	N0002B	P0001A	0.95	1
1049	N0001A	P0001A	1.50	1
1050	N0002B	P0001A	4.80	6
1055	N0001A	P0001A	6.37	5
1072	N0001A	P0001A	1.50	1
1080	N0001A	P0001A	3.00	2
1081	N0002B	P0001A	1.60	2
1083	N0001A	P0001A	3.06	2
1083	N0001A	P1234A	4.50	3
1084	N0001A	P1234A	7.50	5
1084	N0002B	P5678B	5.00	5
1085	N0001A	P1234A	1.50	1
1086	N0002B	P5678B	1.00	1
1087	N0002B	P5678B	1.00	1
1088	N0002B	P0001A	0.80	1
1089	N0001A	P0001A	1.53	1
1089	N0002B	P5678B	1.00	1
1089	N0002B	P0001A	0.80	1
1089	N0001A	P0002B	1.39	1
1090	N0002B	P5678B	1.00	1
1091	N0001A	P675ER	4.60	2
1091	N0001A	P444JJ	9.60	6
1091	N0002B	P0001A	0.80	1
1091	N0001A	P0002B	1.39	1
1092	N0001A	P1234A	6.00	4
1092	N0002B	P5678B	3.00	3
1092	N0004D	P990II	9.00	4
1092	N0001A	P675ER	6.90	3
1093	N0002B	P0001A	0.80	1
1093	N0002B	P5678B	15.00	15
1093	N0004D	P990II	2.25	1
1094	N0001A	P675ER	2.18	1
1094	N0002B	P5678B	1.90	2
1095	N0002B	P675ER	6.37	3
1095	N0001A	P0002B	2.36	2
1095	N0001A	P1234A	1.27	1
1095	N0002B	P5678B	0.85	1
1096	N0002B	P5678B	1.00	1
1096	N0001A	P1234A	1.50	1
1096	N0004D	P78812	3.20	1
1097	N0002B	P0001A	2.40	3
1097	N0001A	P0003C	0.89	1
1097	N0004D	P665PV	11.70	3
1098	N0004D	P990II	2.25	1
1098	N0004D	P78812	3.20	1
1099	N0002B	P999UU	1.90	1
\.


--
-- Data for Name: fattura; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.fattura (negozio, fornitore, prodotto, dataora, pezzi, totale, data_consegna, numero) FROM stdin;
N0001A	12345678901	P1234A	2025-06-20 09:30:00	50	60.00	2025-06-20	1000
N0002B	10987654321	P5678B	2025-06-21 10:00:00	100	90.00	2025-06-21	1001
N0001A	12345678901	P1234A	2025-06-23 00:00:58.857186	20	44.00	2025-06-23	1002
N0001A	10987654321	P0001A	2025-06-24 22:01:00.667424	50	75.00	2025-06-24	1003
N0001A	10987654321	P0001A	2025-06-24 22:01:37.27696	50	75.00	2025-06-24	1004
N0001A	12345678901	P0001A	2025-06-24 22:39:07.43853	20	16.00	2025-06-24	1005
N0001A	12345678901	P0001A	2025-06-24 22:40:33.676989	20	16.00	2025-06-24	1006
N0002B	12345678901	P0001A	2025-06-24 22:41:07.090933	20	16.00	2025-06-24	1007
N0002B	12345678901	P0001A	2025-06-24 22:41:28.25562	20	16.00	2025-06-24	1008
N0002B	10987654321	P0001A	2025-06-24 22:41:42.421804	20	18.00	2025-06-24	1009
N0001A	10987654321	P0001A	2025-07-03 23:19:07.105061	12	10.80	2025-07-03	1010
N0001A	12345678901	P0001A	2025-07-03 23:19:41.32134	9	7.20	2025-07-03	1011
N0001A	10987654321	P0001A	2025-07-03 23:20:19.825734	10	9.00	2025-07-03	1012
N0001A	10987654321	P0001A	2025-07-03 23:53:41.177824	10	9.00	2025-07-03	1013
N0001A	12345678901	P675ER	2025-07-06 19:13:19.035066	50	49.50	2025-07-06	1014
N0002B	12345678901	P675ER	2025-07-06 22:09:28.409334	20	19.80	2025-07-11	1015
N0001A	12345678901	P675ER	2025-07-07 14:42:42.155094	5	4.95	2025-07-12	1016
N0001A	10987654321	P444JJ	2025-07-07 15:23:06.328898	10	10.10	2025-07-12	1017
N0002B	12345678901	P000PP	2025-07-07 20:59:21.263291	100	10.00	2025-07-12	1018
N0004D	10987654321	P990II	2025-07-07 21:00:23.513339	30	46.50	2025-07-12	1019
N0001A	10987654321	P0001A	2025-07-08 15:13:48.7384	20	18.00	2025-07-13	1020
N0001A	98765432109	P1234A	2025-07-09 20:12:58.772304	10	11.00	2025-04-12	1023
N0004D	10987654321	P78812	2025-07-09 20:14:27.460946	15	16.20	2025-07-14	1024
N0004D	10987654321	P665PV	2025-07-09 20:14:58.338876	20	23.60	2025-07-14	1025
N0004D	65764534376	P888CD	2025-07-09 20:15:33.020851	20	25.00	2025-07-14	1026
N0001A	10987654321	P345OL	2025-07-09 20:15:56.43395	4	19.56	2025-07-14	1027
N0001A	12345678901	P000PP	2025-07-09 20:16:30.094185	50	5.00	2025-07-14	1028
N0002B	10987654321	P334RT	2025-07-09 20:16:48.203444	20	6.00	2025-07-14	1029
N0001A	65764534376	P777RU	2025-07-09 20:17:12.268351	10	14.00	2025-07-14	1030
N0002B	12345678901	P999UU	2025-07-09 20:18:13.228465	30	39.00	2025-07-14	1031
\.


--
-- Data for Name: fornitore; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.fornitore (piva, citta, via_civico, nome, email, attivo) FROM stdin;
98765432109	Napoli	Via Fornitori 3	Fornitore 3 s.r.l.s	fornitore3@gmail.com	f
10987654321	Torino	Via Fornitori 2	Fornitore 2 s.p.a	fornitore2@gmail.com	t
12345678901	Milano	Via Fornitori 1	Fornitore 1 s.r.l	fornitore1@gmail.com	t
65764534376	Roma	Via Fornitori 4	Fornitore 4 s.n.c	fornitore4@gmail.com	t
\.


--
-- Data for Name: giorno; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.giorno (giorno) FROM stdin;
0
1
2
3
4
5
6
\.


--
-- Data for Name: inventario; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.inventario (prodotto, negozio, prezzo, pezzi) FROM stdin;
P665PV	N5678P	3.00	0
P000PP	N5678P	0.21	0
P444JJ	N5678P	1.45	0
P000PP	N0002B	0.25	100
P444JJ	N0001A	1.60	4
P1234A	N0002B	1.49	0
P675ER	N0001A	2.30	49
P0001A	N0001A	1.53	116
P334RT	N0001A	0.75	0
P675ER	N0002B	2.50	17
P0002B	N0001A	1.39	19
P888CD	N0004D	4.99	20
P345OL	N0001A	7.99	4
P000PP	N0001A	0.30	50
P334RT	N0002B	0.99	20
P777RU	N0001A	2.09	10
P5678B	N0002B	1.00	87
P1234A	N0001A	1.50	21
P0001A	N0002B	0.80	38
P0003C	N0001A	0.89	42
P665PV	N0004D	3.90	17
P990II	N0004D	2.25	24
P78812	N0004D	3.20	13
P999UU	N0002B	1.90	29
\.


--
-- Data for Name: magazzino; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.magazzino (prodotto, fornitore, prezzo, pezzi) FROM stdin;
P1234A	12345678901	1.20	80
P5678B	10987654321	0.90	500
P0001A	12345678901	0.80	1
P675ER	12345678901	0.99	725
P444JJ	10987654321	1.01	40
P990II	10987654321	1.55	270
P0001A	10987654321	0.90	628
P78812	12345678901	1.10	150
P0003C	10987654321	0.95	200
P0002B	12345678901	0.85	60
P665PV	65764534376	1.20	120
P444JJ	65764534376	1.00	70
P990II	12345678901	1.60	110
P000PP	10987654321	0.12	300
P5678B	65764534376	0.92	210
P345OL	65764534376	5.01	40
P78812	10987654321	1.08	45
P665PV	10987654321	1.18	55
P888CD	65764534376	1.25	330
P345OL	10987654321	4.89	76
P000PP	12345678901	0.10	850
P334RT	10987654321	0.30	70
P777RU	65764534376	1.40	30
P999UU	12345678901	1.30	20
\.


--
-- Data for Name: negozio; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.negozio (codice, via_civico, citta, attivo, responsabile, email) FROM stdin;
N0001A	Via Milano 10	Milano	t	Mario Rossi	negozio@shopchain.com
N0004D	Via Roma 21	Roma	t	Giorgio Bianchi	negozio@shopchain.com
N0003C	Viale indipendenza 35	Napoli	f	Marco Esposito	negozio@shopchain.com
N0002B	Corso Francia 22	Torino	t	Luca Verdi	negozio@shopchain.com
N5678P	Via Girolamo Cardano 81	Varese	f	Paolo Verdi	varesevgc@shopchain.com
\.


--
-- Data for Name: orario; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.orario (negozio, giorno, apertura, chiusura) FROM stdin;
N0001A	1	09:00:00	18:00:00
N0001A	2	09:00:00	18:00:00
N0002B	1	10:00:00	19:00:00
\.


--
-- Data for Name: ordine; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.ordine (codice, citta, via_civico, data_ordine, data_consegna, sconto, cliente, totale_scontato) FROM stdin;
1000	Milano	Via Milano 100	2025-06-01	2025-06-03	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1001	Milano	Via Milano 100	2025-06-22	2025-06-27	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1002	Milano	Via Golgi 11	2025-05-03	2025-05-08	0	0d980cdc-52c9-4812-af21-e21d03c9d224	0.00
1037	Milano	Via Golgi 11	2025-05-03	2025-05-08	15	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1034	Milano	Via Golgi 11	2025-05-03	2025-05-08	5	84baf374-2b23-4f2c-b4d3-e24084358e28	6.00
1042	Napoli	Via Loreto 11	2025-06-29	2025-07-04	0	f2a0109a-5b9e-43d3-bf9e-eede6e14dc76	0.00
1046	Torino	Via Verdi 2	2025-06-29	2025-07-04	5	dffd60fa-19b1-4118-af27-bfb3059b8a6a	0.05
1047	Napoli	Via Loreto 11	2025-06-30	2025-07-05	0	f2a0109a-5b9e-43d3-bf9e-eede6e14dc76	0.00
1048	Napoli	Via Loreto 11	2025-06-30	2025-07-05	0	f2a0109a-5b9e-43d3-bf9e-eede6e14dc76	0.00
1049	Napoli	Via Loreto 11	2025-06-30	2025-07-05	0	f2a0109a-5b9e-43d3-bf9e-eede6e14dc76	0.00
1050	Napoli	Via Loreto 11	2025-06-30	2025-07-05	0	f2a0109a-5b9e-43d3-bf9e-eede6e14dc76	0.00
1051	Milano	Via Roma 1	2025-07-02	2025-07-07	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1052	Milano	Via Roma 1	2025-07-02	2025-07-07	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1053	Milano	Via Roma 1	2025-07-02	2025-07-07	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1054	Milano	Via Roma 1	2025-07-02	2025-07-07	5	84baf374-2b23-4f2c-b4d3-e24084358e28	0.36
1055	Milano	Via Roma 1	2025-07-02	2025-07-07	15	84baf374-2b23-4f2c-b4d3-e24084358e28	2.26
1056	Milano	Via Roma 1	2025-07-02	2025-07-07	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1061	Milano	Via Roma 1	2025-07-02	2025-07-07	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1069	Milano	Via Roma 1	2025-07-02	2025-07-07	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1070	Milano	Via Roma 1	2025-07-02	2025-07-07	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1071	Milano	Via Roma 1	2025-07-02	2025-07-07	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1072	Milano	Via Roma 1	2025-07-02	2025-07-07	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1079	Milano	Via Roma 1	2025-07-02	2025-07-07	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1080	Milano	Via Roma 1	2025-07-03	2025-07-08	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1081	Padova	Via Ludovico il Moro, 7	2025-07-03	2025-07-08	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1082	Padova	Via Ludovico il Moro, 7	2025-07-03	2025-07-08	15	84baf374-2b23-4f2c-b4d3-e24084358e28	0.59
1083	Bari	Via prova 11	2025-07-06	2025-07-11	0	f2a0109a-5b9e-43d3-bf9e-eede6e14dc76	0.00
1084	Milano	Via Ludovico il Moro 7	2025-07-07	2025-07-12	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1085	Milano	Via Ludovico il Moro 7	2025-07-07	2025-07-12	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1086	Milano	Via Ludovico il Moro 7	2025-07-07	2025-07-12	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1087	Milano	Via Ludovico il Moro 7	2025-07-07	2025-07-12	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1088	Milano	Via Ludovico il Moro 7	2025-07-07	2025-07-14	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1089	Milano	Via Ludovico il Moro 7	2025-07-07	2025-07-10	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1090	Milano	Via Ludovico il Moro 7	2025-07-07	2025-07-09	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1091	Milano	Via Ludovico il Moro 7	2025-07-07	2025-07-11	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1092	Milano	Via Ludovico il Moro 7	2025-07-07	2025-07-12	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
1093	Napoli	Via Loreto 15	2025-07-08	2025-07-15	0	f2a0109a-5b9e-43d3-bf9e-eede6e14dc76	0.00
1094	Milano	Via Ludovico il Moro 15	2025-07-08	2025-07-13	5	84baf374-2b23-4f2c-b4d3-e24084358e28	0.22
1095	Milano	Via Ludovico il Moro 15	2025-07-09	2025-07-14	15	84baf374-2b23-4f2c-b4d3-e24084358e28	1.93
1096	Milano	Via amendola 15	2025-07-09	2025-07-14	0	4a161ef2-e3f1-4c9d-aa18-3ce3b0490549	0.00
1097	Milano	Via amendola 15	2025-07-09	2025-07-14	0	4a161ef2-e3f1-4c9d-aa18-3ce3b0490549	0.00
1098	Milano	Via amendola 15	2025-07-09	2025-07-14	0	4a161ef2-e3f1-4c9d-aa18-3ce3b0490549	0.00
1099	Milano	Via Ludovico il Moro 15	2025-07-09	2025-07-14	0	84baf374-2b23-4f2c-b4d3-e24084358e28	0.00
\.


--
-- Data for Name: prodotto; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.prodotto (codice, nome, descrizione, immagine) FROM stdin;
P1234A	Pane	Pane fresco	https://www.davidezambelli.com/wp-content/uploads/2023/10/pane-fatto-in-casa-1-1300x731.jpg
P5678B	Latte	Latte intero 1L	https://www.lattesano.it/sites/default/files/prodotti/immagine_prodotto/latte%20uht%20Italia%20Intero%201%20litro%20e%20500ml%20WEB.jpg
P78812	Confezione Pan di stelle	Confezione da 700g di Pan di Stelle Mulino Bianco	https://content.dambros.it/uploads/2023/10/30124736/0000045682.png
P0001A	Uova 6 pezzi	6 uova fresche	https://naturafresca.shop/cdn/shop/products/uovacolesterolo_thumb_720_480.jpg?v=1587500579
P0003C	Insalata Bonduelle in busta	150g di insalata in busta, cuor di lattuga	\N
P888CD	Hamburger di bovino 100g	100 g di hamburger di bovino	https://formentocarni.it/sites/default/files/styles/max_650x650/public/2024-08/SB_Hamburger_BA_100gr.png.webp?itok=B1VX5ZpV
P0002B	Coca Cola 0.5L	Bottiglia di Coca Cola in plastica da 0.5L	https://d2f5fuie6vdmie.cloudfront.net/asset/ita/2024/12/2/22eab153b2d8ed6eb53baea55b0700185308e840.jpg
P675ER	Cioccolato al latte Lindt	Tavoletta da 100g di cioccolato al latte Lindt	https://m.media-amazon.com/images/I/81SseNNtxGL._UF350,350_QL80_.jpg
P345OL	Nigiri mix tonno e salmone	3pz di nigiri al salmone e 3pz al tonno	https://sushidaily.com/media/utsnfd0i/nigiri-duo-salmon-tuna.jpg
P665PV	Olive ascolane surgelate	250g di olive ascolane surgelate	https://bennet-cdn.thron.com/delivery/public/thumbnail/bennet/959b12ea-293d-4f04-90ce-72747f2918de/BEB9AN0/std/1000X1000/M_0704023_1?format=auto
P999UU	Riso Carnaroli	1Kg di riso Carnaroli Terre d'Italia	https://www.carrefour.it/on/demandware.static/-/Sites-carrefour-master-catalog-IT/default/dwe9d698b4/large/RISOCARNAROLI1KGTDI-8012666504633-5.png
P334RT	Spaghetti n.5 Barilla	500g di spaghetti n.5 Barilla	https://m.media-amazon.com/images/I/712+CWsZlWL.jpg
P777RU	Caffè Lavazza qualità rossa	250g di caffè lavazza qualità rossa	https://spesadoc.com/4382-large_default/caffe-qualita-rossa-lavazza-confezione-da-250-g.jpg
P444JJ	Bottiglia thè alla pesca	1.25l di thè alla pesca e rosa Fuze Tea	https://d2f5fuie6vdmie.cloudfront.net/asset/ita/2024/12/11/d432d52f54d3f19f937b181c20137bf51b414545.jpg
P990II	Passata di pomodoro Mutti	700g di passata di pomodoro Mutti	https://www.carrefour.it/on/demandware.static/-/Sites-carrefour-master-catalog-IT/default/dwf07ef90c/large/PASSATAMUTTIINBOTTIGLIA-0000080042563-1.png
P000PP	Bottiglia d'acqua naturale	Bottiglia da 2l di acqua naturale Levissima	https://www.levissima.it/sites/site.prod1.levissima.it/files/2024-02/Levissima_naturale_2_lt_grande.jpg
\.


--
-- Data for Name: tessera; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.tessera (cliente, data_richiesta, punti, negozio) FROM stdin;
84baf374-2b23-4f2c-b4d3-e24084358e28	2024-01-01	328	N0001A
8b37d70c-121c-48e4-8ff7-6fd18bf096d8	2025-03-25	134	N0001A
815c9f09-9c3d-4b42-8354-b04515c5d5fb	2025-05-04	134	N0001A
dffd60fa-19b1-4118-af27-bfb3059b8a6a	2024-03-15	84	N0002B
e1d82f9a-e2e2-442d-91af-02825861f89e	2025-07-05	0	N0001A
fb306306-91d9-48fa-b33e-47189486b9f4	2022-09-27	301	N0003C
0d980cdc-52c9-4812-af21-e21d03c9d224	2025-07-06	0	N0003C
\.


--
-- Data for Name: utente; Type: TABLE DATA; Schema: progettonegozi; Owner: -
--

COPY progettonegozi.utente (id, username, password, disabilitato, cliente) FROM stdin;
92c45bf4-7473-4587-9c4e-2bceece16811	mttlnz99	$2a$06$fRoS.wj7ltwqDzKAXihth.fjQCgPqzkX8l70syZBhF0f13cphV566	f	942b6c5f-e3e8-4478-888f-f24282b3ef40
7d301272-8d84-4936-b76f-d008ffc8e54c	fraimondo8997	$2a$06$WHbTCvdQgb5VBPVY5bjA7uc/tZhi7mWlLS6It8cfLg/MXW5vYA63u	f	f2a0109a-5b9e-43d3-bf9e-eede6e14dc76
eb261c26-ffbc-4f82-ba2e-e94578ce01f2	mrossi8899	$2a$06$sATfmmDj0Bbe66sYp2SgXO.36nTFFduEWBW/uLZ9Ne0VT.IV851yW	f	84baf374-2b23-4f2c-b4d3-e24084358e28
ee549125-0b87-45a7-af27-25b750f629e3	sarafontana11	$2a$06$j7SpnbS6A.exx4U4lB2aHeiZ81PazeFrHdf/3uz0tohZwAKhk8Z6m	f	1b05a010-d123-4c4a-a586-dc0fad3f6062
2333c8aa-76b5-441d-944a-54cb27311d1a	manager1	$2a$06$7b7.L/j8lQUJGlc5SliO5.80gzA9eYbKMvDk4tVZOeIhM4d05w9nS	f	\N
98cabfc2-4372-4a39-ac04-d8c870120faf	mcolombomi27	$2a$06$CP0hW4eiasqRPUss4rcJgu8x/zwXXuo3eRpB5ZQriDkcUyD/4OsWK	f	e9fc7e32-9cd4-4c62-8653-8681235f3d76
9f8b4857-e352-489b-b13b-38f5ff42f838	gverdi1122	$2a$06$BLaJtZoPF53sO7WXCQdw4.g.yeShmLZkNtE8/SpgLkE5/mAsg5c7.	f	4a161ef2-e3f1-4c9d-aa18-3ce3b0490549
22265579-4af3-4032-8bbf-615376836cae	mttrssni1516	$2a$06$wjVyNCaYFU9BBWMyFMET2ubn8QHI.hm/4yKtXjVcd6IIFI/AbYanG	f	e1d82f9a-e2e2-442d-91af-02825861f89e
fd8fec67-8f53-4820-8c57-9c90dc2f94b2	cbianchi88	$2a$06$mfAByIGxbVrFz9upuvsoIe7ZbITtJhSjTyuNQ6lVZb83PFuPbN.n6	t	dffd60fa-19b1-4118-af27-bfb3059b8a6a
\.


--
-- Name: fattura_numero_seq; Type: SEQUENCE SET; Schema: progettonegozi; Owner: -
--

SELECT pg_catalog.setval('progettonegozi.fattura_numero_seq', 1031, true);


--
-- Name: ordine_codice_seq; Type: SEQUENCE SET; Schema: progettonegozi; Owner: -
--

SELECT pg_catalog.setval('progettonegozi.ordine_codice_seq', 1101, true);


--
-- Name: carrello carrello_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.carrello
    ADD CONSTRAINT carrello_pkey PRIMARY KEY (cliente, negozio, prodotto);


--
-- Name: categoria categoria_nome_key; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.categoria
    ADD CONSTRAINT categoria_nome_key UNIQUE (nome);


--
-- Name: categoria categoria_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.categoria
    ADD CONSTRAINT categoria_pkey PRIMARY KEY (codice);


--
-- Name: classificazione classificazione_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.classificazione
    ADD CONSTRAINT classificazione_pkey PRIMARY KEY (prodotto, categoria);


--
-- Name: cliente cliente_cf_key; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.cliente
    ADD CONSTRAINT cliente_cf_key UNIQUE (cf);


--
-- Name: cliente cliente_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.cliente
    ADD CONSTRAINT cliente_pkey PRIMARY KEY (id);


--
-- Name: dettaglio dettaglio_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.dettaglio
    ADD CONSTRAINT dettaglio_pkey PRIMARY KEY (ordine, negozio, prodotto);


--
-- Name: fattura fattura_numero_unique; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.fattura
    ADD CONSTRAINT fattura_numero_unique UNIQUE (numero);


--
-- Name: fattura fattura_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.fattura
    ADD CONSTRAINT fattura_pkey PRIMARY KEY (negozio, fornitore, prodotto, dataora);


--
-- Name: fornitore fornitore_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.fornitore
    ADD CONSTRAINT fornitore_pkey PRIMARY KEY (piva);


--
-- Name: giorno giorno_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.giorno
    ADD CONSTRAINT giorno_pkey PRIMARY KEY (giorno);


--
-- Name: inventario inventario_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.inventario
    ADD CONSTRAINT inventario_pkey PRIMARY KEY (prodotto, negozio);


--
-- Name: magazzino magazzino_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.magazzino
    ADD CONSTRAINT magazzino_pkey PRIMARY KEY (prodotto, fornitore);


--
-- Name: negozio negozio_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.negozio
    ADD CONSTRAINT negozio_pkey PRIMARY KEY (codice);


--
-- Name: orario orario_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.orario
    ADD CONSTRAINT orario_pkey PRIMARY KEY (negozio, giorno);


--
-- Name: ordine ordine_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.ordine
    ADD CONSTRAINT ordine_pkey PRIMARY KEY (codice);


--
-- Name: prodotto prodotto_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.prodotto
    ADD CONSTRAINT prodotto_pkey PRIMARY KEY (codice);


--
-- Name: tessera tessera_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.tessera
    ADD CONSTRAINT tessera_pkey PRIMARY KEY (cliente);


--
-- Name: utente utente_cliente_key; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.utente
    ADD CONSTRAINT utente_cliente_key UNIQUE (cliente);


--
-- Name: utente utente_pkey; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.utente
    ADD CONSTRAINT utente_pkey PRIMARY KEY (id);


--
-- Name: utente utente_username_key; Type: CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.utente
    ADD CONSTRAINT utente_username_key UNIQUE (username);


--
-- Name: dettaglio aggiorna_punti_ordini_aggiornamento_trigger; Type: TRIGGER; Schema: progettonegozi; Owner: -
--

CREATE TRIGGER aggiorna_punti_ordini_aggiornamento_trigger AFTER UPDATE ON progettonegozi.dettaglio FOR EACH ROW EXECUTE FUNCTION progettonegozi.aggiorna_punti_ordini_aggiornamento_function();


--
-- Name: dettaglio aggiorna_punti_ordini_inserimento_trigger; Type: TRIGGER; Schema: progettonegozi; Owner: -
--

CREATE TRIGGER aggiorna_punti_ordini_inserimento_trigger AFTER INSERT ON progettonegozi.dettaglio FOR EACH ROW EXECUTE FUNCTION progettonegozi.aggiorna_punti_ordini_inserimento_function();


--
-- Name: dettaglio aggiornamento_inventario_trigger; Type: TRIGGER; Schema: progettonegozi; Owner: -
--

CREATE TRIGGER aggiornamento_inventario_trigger BEFORE INSERT ON progettonegozi.dettaglio FOR EACH ROW EXECUTE FUNCTION progettonegozi.aggiornamento_inventario_function();


--
-- Name: fattura aggiornamento_magazzino_fornitori_trigger; Type: TRIGGER; Schema: progettonegozi; Owner: -
--

CREATE TRIGGER aggiornamento_magazzino_fornitori_trigger BEFORE INSERT ON progettonegozi.fattura FOR EACH ROW EXECUTE FUNCTION progettonegozi.aggiornamento_magazzino_fornitori_function();


--
-- Name: ordine inserimento_sconto_ordine_trigger; Type: TRIGGER; Schema: progettonegozi; Owner: -
--

CREATE TRIGGER inserimento_sconto_ordine_trigger BEFORE INSERT ON progettonegozi.ordine FOR EACH ROW EXECUTE FUNCTION progettonegozi.inserimento_sconto_ordine_function();


--
-- Name: negozio refresh_aggiornamento_negozio_trigger; Type: TRIGGER; Schema: progettonegozi; Owner: -
--

CREATE TRIGGER refresh_aggiornamento_negozio_trigger AFTER UPDATE ON progettonegozi.negozio FOR EACH ROW EXECUTE FUNCTION progettonegozi.refresh_aggiornamento_negozio_function();


--
-- Name: tessera refresh_azioni_tessera_trigger; Type: TRIGGER; Schema: progettonegozi; Owner: -
--

CREATE TRIGGER refresh_azioni_tessera_trigger AFTER INSERT OR DELETE OR UPDATE ON progettonegozi.tessera FOR EACH ROW EXECUTE FUNCTION progettonegozi.refresh_azioni_tessera_function();


--
-- Name: fornitore soft_delete_fornitore_trigger; Type: TRIGGER; Schema: progettonegozi; Owner: -
--

CREATE TRIGGER soft_delete_fornitore_trigger BEFORE DELETE ON progettonegozi.fornitore FOR EACH ROW EXECUTE FUNCTION progettonegozi.soft_delete_fornitore_function();


--
-- Name: negozio soft_delete_negozio_trigger; Type: TRIGGER; Schema: progettonegozi; Owner: -
--

CREATE TRIGGER soft_delete_negozio_trigger BEFORE DELETE ON progettonegozi.negozio FOR EACH ROW EXECUTE FUNCTION progettonegozi.soft_delete_negozio_function();


--
-- Name: carrello carrello_cliente_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.carrello
    ADD CONSTRAINT carrello_cliente_fkey FOREIGN KEY (cliente) REFERENCES progettonegozi.cliente(id) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: carrello carrello_negozio_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.carrello
    ADD CONSTRAINT carrello_negozio_fkey FOREIGN KEY (negozio) REFERENCES progettonegozi.negozio(codice) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: carrello carrello_prodotto_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.carrello
    ADD CONSTRAINT carrello_prodotto_fkey FOREIGN KEY (prodotto) REFERENCES progettonegozi.prodotto(codice) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: classificazione classificazione_categoria_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.classificazione
    ADD CONSTRAINT classificazione_categoria_fkey FOREIGN KEY (categoria) REFERENCES progettonegozi.categoria(codice) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: classificazione classificazione_prodotto_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.classificazione
    ADD CONSTRAINT classificazione_prodotto_fkey FOREIGN KEY (prodotto) REFERENCES progettonegozi.prodotto(codice) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: dettaglio dettaglio_negozio_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.dettaglio
    ADD CONSTRAINT dettaglio_negozio_fkey FOREIGN KEY (negozio) REFERENCES progettonegozi.negozio(codice) ON UPDATE CASCADE;


--
-- Name: dettaglio dettaglio_ordine_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.dettaglio
    ADD CONSTRAINT dettaglio_ordine_fkey FOREIGN KEY (ordine) REFERENCES progettonegozi.ordine(codice) ON UPDATE CASCADE;


--
-- Name: dettaglio dettaglio_prodotto_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.dettaglio
    ADD CONSTRAINT dettaglio_prodotto_fkey FOREIGN KEY (prodotto) REFERENCES progettonegozi.prodotto(codice) ON UPDATE CASCADE;


--
-- Name: fattura fattura_fornitore_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.fattura
    ADD CONSTRAINT fattura_fornitore_fkey FOREIGN KEY (fornitore) REFERENCES progettonegozi.fornitore(piva) ON UPDATE CASCADE;


--
-- Name: fattura fattura_negozio_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.fattura
    ADD CONSTRAINT fattura_negozio_fkey FOREIGN KEY (negozio) REFERENCES progettonegozi.negozio(codice) ON UPDATE CASCADE;


--
-- Name: fattura fattura_prodotto_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.fattura
    ADD CONSTRAINT fattura_prodotto_fkey FOREIGN KEY (prodotto) REFERENCES progettonegozi.prodotto(codice) ON UPDATE CASCADE;


--
-- Name: inventario inventario_negozio_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.inventario
    ADD CONSTRAINT inventario_negozio_fkey FOREIGN KEY (negozio) REFERENCES progettonegozi.negozio(codice) ON UPDATE CASCADE;


--
-- Name: inventario inventario_prodotto_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.inventario
    ADD CONSTRAINT inventario_prodotto_fkey FOREIGN KEY (prodotto) REFERENCES progettonegozi.prodotto(codice) ON UPDATE CASCADE;


--
-- Name: magazzino magazzino_fornitore_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.magazzino
    ADD CONSTRAINT magazzino_fornitore_fkey FOREIGN KEY (fornitore) REFERENCES progettonegozi.fornitore(piva) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: magazzino magazzino_prodotto_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.magazzino
    ADD CONSTRAINT magazzino_prodotto_fkey FOREIGN KEY (prodotto) REFERENCES progettonegozi.prodotto(codice) ON UPDATE CASCADE;


--
-- Name: orario orario_giorno_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.orario
    ADD CONSTRAINT orario_giorno_fkey FOREIGN KEY (giorno) REFERENCES progettonegozi.giorno(giorno);


--
-- Name: orario orario_negozio_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.orario
    ADD CONSTRAINT orario_negozio_fkey FOREIGN KEY (negozio) REFERENCES progettonegozi.negozio(codice) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: ordine ordine_cliente_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.ordine
    ADD CONSTRAINT ordine_cliente_fkey FOREIGN KEY (cliente) REFERENCES progettonegozi.cliente(id) ON UPDATE CASCADE;


--
-- Name: tessera tessera_cliente_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.tessera
    ADD CONSTRAINT tessera_cliente_fkey FOREIGN KEY (cliente) REFERENCES progettonegozi.cliente(id) ON UPDATE CASCADE;


--
-- Name: tessera tessera_negozio_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.tessera
    ADD CONSTRAINT tessera_negozio_fkey FOREIGN KEY (negozio) REFERENCES progettonegozi.negozio(codice) ON UPDATE CASCADE;


--
-- Name: utente utente_cliente_fkey; Type: FK CONSTRAINT; Schema: progettonegozi; Owner: -
--

ALTER TABLE ONLY progettonegozi.utente
    ADD CONSTRAINT utente_cliente_fkey FOREIGN KEY (cliente) REFERENCES progettonegozi.cliente(id) ON UPDATE CASCADE ON DELETE CASCADE;


--
-- Name: tessere_negozi_chiusi; Type: MATERIALIZED VIEW DATA; Schema: progettonegozi; Owner: -
--

REFRESH MATERIALIZED VIEW progettonegozi.tessere_negozi_chiusi;


--
-- PostgreSQL database dump complete
--

