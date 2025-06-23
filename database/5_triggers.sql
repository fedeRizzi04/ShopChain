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




