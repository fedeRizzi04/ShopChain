set search_path to progettonegozi;

-- Saldi punti: elenco aggiornato dei clienti che hanno una tessera fedeltà con un saldo punti superiore a 300 punti
create view clienti_sopra_300_punti as(
select c.*, t.punti as punti
from tessera t inner join cliente c on t.cliente = c.id 
where t.punti > 300
); 



-- Vista materializzata che mantiene le tessere dei clienti che hanno aperto essa in un negozio che è stato chiuso.

create materialized view tessere_negozi_chiusi as
    select t.*
    from tessera t inner join negozio n on t.negozio = n.codice
    where n.attivo = false;