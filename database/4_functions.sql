set search_path to progettonegozi;


-- Lista tesserati: dato un negozio è necessario sapere la lista dei clienti a cui è stata emessa una tessera da tale negozio

create or replace function lista_tesserati_negozio(char(6)) returns setof cliente as 
$$ 
declare
    record cliente%ROWTYPE;
begin

    for record in
        select c.*
        from negozio n inner join tessera t on n.codice = t.negozio inner join cliente c on t.cliente = c.id
        where lower(n.codice) = lower($1)
    loop
        return next record;
    end loop;
    return;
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
        raise info 'Impossibile piazzare un ordine da parte di un negozio verso un fornitore per un prodotto in quantità nulla o negativa';
        return;
    end if;

    select fornitore, prezzo into fornitoreFattura, prezzoProdotto
    from magazzino
    where prodotto = $2 and pezzi >= $3
    order by prezzo asc; 

    if not found then 
        raise info 'Non sono presenti fornitori che hanno disponibilità a sufficienza del prodotto richiesto';
        return;
    end if;

    insert into fattura (negozio, fornitore, prodotto, dataora, pezzi, totale)
    values ($1, fornitoreFattura, $2, now()::timestamp, $3, prezzoProdotto * $3);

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

