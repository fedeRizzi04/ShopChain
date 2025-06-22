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
        update tessera set punti = punti + floor(new.prezzoUnitario * new.pezzi) where cliente = idcliente;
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
    if new.prezzoUnitario <> old.PrezzoUnitario or new.pezzi <> old.pezzi then
        puntiPrima := floor(old.prezzoUnitario * old.pezzi);
        puntiOra := floor(new.prezzoUnitario * new.pezzi);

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
