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

-- da controllare!!!!!!!!!!!!!!
