set search_path to progettonegozi;


-- Lista tesserati: dato un negozio è necessario sapere la lista dei clienti a cui è stata emessa una tessera da tale negozio

create or replace function lista_tesserati_negozio(char(6)) returns table (
    id uuid,
    cf char(16),
    nome varchar(30),
    cognome varchar(30), 
    via_civico varchar(100),
    citta varchar(30), 
    username varchar(32)
) as 
$$ 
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
$$ language plpgsql; 


-- Storico ordini a fornitori: dato un fornitore sapere tutti gli ordini effettuati presso di lui
create or replace function ordini_fornitore(char(11)) returns setof fattura as 
$$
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
$$ language plpgsql;


-- Ordine di un negozio relativo ad un dato prodotto. Quando un negozio deve effettuare un ordine di un dato prodotto
-- per una data quantità, il fornitore viene scelto sulla base dell'economicità (oltre a scegliere quello che ha a disposizione 
-- la quantità indicata). 

-- $1 = negozio, $2 = prodotto, $3 = pezzi 
create or replace function ordine_negozio_prodotto_fornitore(char(6), char(6), integer) returns void as
$$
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
$$ language 'plpgsql'; 


-- funzione di login
create or replace function login(varchar(32), text) returns utente as
$$
declare
    record utente;
begin
    select * into record
    from utente
    where username = $1 and password = crypt($2, password); 

    return record; 
end;
$$ language 'plpgsql'; 

-- funzione di inserimento o aggiornamento carrello
create or replace function aggiorna_inserisci_carrello(uuid, char(6), char(6), integer) returns bool as 
$$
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
$$ language 'plpgsql'; 


-- funzione per far piazzare un ordine ad un utente. Tutto ciò che ha nel carrello viene ordinato
create or replace function ordine_utente_carrello(uuid, integer, date) returns boolean as
$$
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
$$ language 'plpgsql';


-- Funzione che restituisce i punti sulla tessera del cliente. Restituisce -1 se non ha la tessera
create or replace function punti_tessera(uuid) returns integer as
$$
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
$$ language 'plpgsql'; 

