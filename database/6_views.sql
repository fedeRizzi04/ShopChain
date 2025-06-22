-- Saldi punti: elenco aggiornato dei clienti che hanno una tessera fedeltà con un saldo punti superiore a 300 punti
create view clienti_sopra_300_punti as(
select c.*, t.punti as punti
from tessera t inner join cliente c on t.cliente = c.id 
where t.punti > 300
); 