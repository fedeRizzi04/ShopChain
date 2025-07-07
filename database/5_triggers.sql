set search_path to progettonegozi;


-- Aggiornamento saldo punti su tessera fedeltà. Per ogni Euro speso, viene accumulato un punto sulla tessera del cliente che effettua la spesa. Il saldo punti su ogni tessera deve essere continuamente aggiornato.


-- Ad ogni inserimento in 'dettaglio' bisogna aggiornare, se il cliente che ha fatto l'ordine ha una tessera, il saldo punti.
-- Inoltre se è stato fatto un aggiornamento di prezzo o pezzi, bisogna aggiornare di conseguenza il saldo punti. 
-- Per la cancellazione, immagino che dopo un po' di anni l'azienda voglia cancellare degli ordini, quindi non diminuisco i punti perchè non sarebbe corretto.

create or replace function aggiorna_punti_ordini_inserimento_function() returns trigger as
$$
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
$$ language 'plpgsql'; 

create trigger aggiorna_punti_ordini_inserimento_trigger
after insert on dettaglio
for each row execute procedure aggiorna_punti_ordini_inserimento_function(); 


create or replace function aggiorna_punti_ordini_aggiornamento_function() returns trigger as
$$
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
            update tessera set punti = punti + (puntiOra - puntiPrima); 
        end if;
    end if;
    return new; 
end;
$$ language plpgsql;

create trigger aggiorna_punti_ordini_aggiornamento_trigger
after update on dettaglio
for each row execute procedure aggiorna_punti_ordini_aggiornamento_function(); 


-- Applicazione sconto sulla spesa: quando viene inserito un ordine con un dato sconto, vengono scalati i punti dalla relativa
-- tessera in base allo sconto. Bisogna controllare che il cliente abbia la tessera e che abbia punti a sufficienza. 
create or replace function inserimento_sconto_ordine_function() returns trigger as
$$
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
$$ language 'plpgsql'; 


create trigger inserimento_sconto_ordine_trigger
before insert on ordine
for each row execute procedure inserimento_sconto_ordine_function(); 

-- decidere se metterlo anche in update per aggiornare i punti. 



-- Aggiornamento disponibilità prodotti dei fornitori: quando si inserisce una fattura verso un fornitore per un dato prodotto,
-- controllo che il fornitore abbia quel prodotto e lo abbia in quantità sufficienti. A questo punto se è tutto corretto allora
-- faccio l'update delle disponibilità. 


create or replace function aggiornamento_magazzino_fornitori_function() returns trigger as
$$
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
$$ language 'plpgsql'; 

create trigger aggiornamento_magazzino_fornitori_trigger
before insert on fattura
for each row execute procedure aggiornamento_magazzino_fornitori_function(); 



-- Mantenimento tessere emesse da negozi chiusi: quando viene chiuso un negozio viene fatta una soft delete. 
-- Occorre implementare un trigger che ad ogni cancellazione di un negozio, setta a false l'attributo attivo e abortisce
-- la delete. 

create or replace function soft_delete_negozio_function() returns trigger as 
$$
begin

    if old.attivo = true then
        update negozio set attivo = false where codice = old.codice;
    end if;
    return null; 
end;
$$ language 'plpgsql'; 

create trigger soft_delete_negozio_trigger 
before delete on negozio
for each row execute procedure soft_delete_negozio_function();

-- Ad ogni update della tabella negozio in cui l'attributo attivo cambia di valore, bisogna fare un refresh della vista
-- materializzata che salva le tessere emesse da negozi chiusi.

create or replace function refresh_aggiornamento_negozio_function() returns trigger as
$$
begin
    if old.attivo <> new.attivo then
        refresh materialized view tessere_negozi_chiusi;
    end if;
    return new;

end;
$$ language 'plpgsql';


create trigger refresh_aggiornamento_negozio_trigger
after update on negozio
for each row execute procedure refresh_aggiornamento_negozio_function(); 




-- se sta venendo inserita una tessera bisogna controllare se essa è associata ad un negozio chiuso. Lo stesso se sta venendo
--- eliminata e lo stesso se sta venendo aggiornata. In questi casi bisogna fare il refresh della view materializzata che contiene
-- le tessere emesse da negozi chiusi

create or replace function refresh_azioni_tessera_function() returns trigger as
$$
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
$$ language 'plpgsql'; 


create trigger refresh_azioni_tessera_trigger
after insert or update or delete on tessera 
for each row execute procedure refresh_azioni_tessera_function();



-- Quando si inserisce un record in dettaglio, bisogna controllare che il negozio abbia il prodotto nella quantità necessaria. 
-- Nel caso bisogna poi diminuire l'inventario. 


-- inoltre devo controllare se l'ordine è scontato. In tal caso mettere il prezzo scontato, altrimenti il cliente prende i punti 
-- anche del totale scontato non pagato.

create or replace function aggiornamento_inventario_function() returns trigger as
$$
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
$$ language 'plpgsql'; 

create trigger aggiornamento_inventario_trigger 
before insert on dettaglio
for each row execute procedure aggiornamento_inventario_function(); 


-- trigger per soft delete di fornitori
create or replace function soft_delete_fornitore_function() returns trigger as
$$
begin
    if old.attivo = true then
        update fornitore set attivo = false where piva = old.piva;
    end if;
    return null; 
end;
$$ language 'plpgsql'; 

create trigger soft_delete_fornitore_trigger
before delete on fornitore
for each row execute procedure soft_delete_fornitore_function();