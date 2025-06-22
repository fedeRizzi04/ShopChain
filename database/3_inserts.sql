SET search_path TO progettonegozi;

-- Popola tabella giorno
INSERT INTO giorno (giorno) VALUES (0), (1), (2), (3), (4), (5), (6);

-- Clienti
INSERT INTO cliente (CF, nome, cognome, via_civico, citta)
VALUES 
  ('RSSMRA85M01H501Z', 'Mario', 'Rossi', 'Via Roma 1', 'Milano'),
  ('BNCLRA92T41A662Z', 'Chiara', 'Bianchi', 'Via Verdi 2', 'Torino');



-- Negozi
INSERT INTO negozio (codice, via_civico, citta, responsabile)
VALUES 
  ('N0001A', 'Via Milano 10', 'Milano', 'Mario Rossi'),
  ('N0002B', 'Corso Francia 22', 'Torino', 'Luca Verdi');

-- Orari
INSERT INTO orario (negozio, giorno, apertura, chiusura)
VALUES 
  ('N0001A', 1, '09:00', '18:00'),
  ('N0001A', 2, '09:00', '18:00'),
  ('N0002B', 1, '10:00', '19:00');

-- Tessere fedeltà
INSERT INTO tessera (cliente, data_richiesta, punti, negozio)
SELECT id, '2024-01-01', 100, 'N0001A' FROM cliente WHERE CF = 'RSSMRA85M01H501Z';

INSERT INTO tessera (cliente, data_richiesta, punti, negozio)
SELECT id, '2024-03-15', 50, 'N0002B' FROM cliente WHERE CF = 'BNCLRA92T41A662Z';

-- Ordini
INSERT INTO ordine (citta, via_civico, data_ordine, data_consegna, sconto, cliente)
SELECT 'Milano', 'Via Milano 100', '2025-06-01', '2025-06-03', 15, id FROM cliente WHERE CF = 'RSSMRA85M01H501Z';

-- Prodotti
INSERT INTO prodotto (codice, nome, descrizione, immagine)
VALUES 
  ('P1234A', 'Pane', 'Pane fresco', 'pane.jpg'),
  ('P5678B', 'Latte', 'Latte intero 1L', 'latte.jpg');

-- Fornitori
INSERT INTO fornitore (PIVA, citta, via_civico)
VALUES 
  ('12345678901', 'Milano', 'Via Fornitori 1'),
  ('10987654321', 'Torino', 'Via Fornitori 2');

-- Magazzino
INSERT INTO magazzino (prodotto, fornitore, prezzo, pezzi)
VALUES 
  ('P1234A', '12345678901', 1.20, 100),
  ('P5678B', '10987654321', 0.90, 200);

-- Fatture
INSERT INTO fattura (negozio, fornitore, prodotto, dataora, pezzi, totale)
VALUES 
  ('N0001A', '12345678901', 'P1234A', '2025-06-20 09:30:00', 50, 60.00),
  ('N0002B', '10987654321', 'P5678B', '2025-06-21 10:00:00', 100, 90.00);

-- Inventario
INSERT INTO inventario (prodotto, negozio, prezzo, pezzi)
VALUES 
  ('P1234A', 'N0001A', 1.50, 80),
  ('P5678B', 'N0002B', 1.00, 150);

-- Carrello
INSERT INTO carrello (cliente, negozio, prodotto, pezzi)
SELECT c.id, 'N0001A', 'P1234A', 2
FROM cliente c WHERE c.CF = 'RSSMRA85M01H501Z';

INSERT INTO carrello (cliente, negozio, prodotto, pezzi)
SELECT c.id, 'N0002B', 'P5678B', 1
FROM cliente c WHERE c.CF = 'BNCLRA92T41A662Z';

-- Dettaglio ordine
INSERT INTO dettaglio (ordine, negozio, prodotto, prezzoUnitario, pezzi)
SELECT o.codice, 'N0001A', 'P1234A', 1.50, 2
FROM ordine o
JOIN cliente c ON o.cliente = c.id
WHERE c.CF = 'RSSMRA85M01H501Z';
