SET search_path TO progetto_negozi;

-- Inserimento giorni della settimana (0=Domenica, 1=Lunedì, ..., 6=Sabato)
INSERT INTO giorno VALUES (0), (1), (2), (3), (4), (5), (6);

-- Inserimento clienti
INSERT INTO cliente (CF, nome, cognome, via_civico, citta) VALUES 
('RSSMRA85M01F205Z', 'Mario', 'Rossi', 'Via Roma 12', 'Milano'),
('BNCGVN90F45H501Y', 'Giovanni', 'Bianchi', 'Corso Italia 45', 'Roma'),
('VRDLCI88T50A123B', 'Lucia', 'Verdi', 'Via Garibaldi 8', 'Napoli'),
('NRILRA92D15B456C', 'Laura', 'Neri', 'Piazza San Marco 3', 'Venezia'),
('FRRPLA87H22C789D', 'Paolo', 'Ferrari', 'Via Torino 67', 'Torino'),
('CSTMTT85L30D012E', 'Matteo', 'Costa', 'Via Dante 23', 'Firenze'),
('BNCLRA89P25E345F', 'Clara', 'Bianchi', 'Viale Europa 89', 'Bologna'),
('MRTNDR91B18F678G', 'Andrea', 'Martini', 'Via Venezia 34', 'Genova'),
('GLLSRA86C12G901H', 'Sara', 'Galli', 'Corso Buenos Aires 156', 'Milano'),
('CMPLGI93S08H234I', 'Luigi', 'Campi', 'Via Nazionale 78', 'Roma'),
('FRNSLV88A45I567J', 'Silvia', 'Franceschi', 'Via del Corso 90', 'Napoli'),
('MRCRCR92T12J890K', 'Carla', 'Marchetti', 'Piazza Duomo 5', 'Milano'),
('PZZLNZ85H28K123L', 'Lorenzo', 'Pozzi', 'Via Po 45', 'Torino'),
('GRSLCU90D22L456M', 'Luca', 'Grassi', 'Via Amendola 67', 'Bari'),
('TRVFRN87F15M789N', 'Francesca', 'Traversi', 'Corso Cavour 23', 'Perugia'),
('SNTMLA91P18N012O', 'Marta', 'Santini', 'Via Mazzini 12', 'Verona'),
('RCCGPP86B25O345P', 'Giuseppe', 'Ricci', 'Viale Monza 234', 'Milano'),
('BRTDVD93L08P678Q', 'Davide', 'Bortolotti', 'Via Tiburtina 567', 'Roma'),
('MNZLNA88M12Q901R', 'Elena', 'Manzoni', 'Via Chiaia 34', 'Napoli'),
('CPPFBC92A30R234S', 'Fabio', 'Cappelli', 'Borgo Ognissanti 78', 'Firenze'),
('RGGRBT85T22S567T', 'Roberto', 'Ruggeri', 'Via Indipendenza 45', 'Bologna'),
('VLNLSN90H15T890U', 'Lisa', 'Valentini', 'Via del Campo 23', 'Genova'),
('BLLMRC87C18U123V', 'Marco', 'Bellini', 'Corso di Porta Romana 89', 'Milano'),
('CTRGLN91F25V456W', 'Giuliana', 'Cattaneo', 'Via Veneto 156', 'Roma'),
('PRSFNC88L12W789X', 'Francesco', 'Parisi', 'Via Toledo 234', 'Napoli');

-- Inserimento negozi
INSERT INTO negozio VALUES 
('N0001A', 'Via Milano 15', 'Milano', true),
('N0002B', 'Corso Roma 234', 'Roma', true),
('N0003C', 'Via Napoli 67', 'Napoli', true),
('N0004D', 'Piazza Venezia 12', 'Venezia', true),
('N0005E', 'Via Torino 89', 'Torino', true),
('N0006F', 'Borgo San Lorenzo 45', 'Firenze', true),
('N0007G', 'Via Indipendenza 123', 'Bologna', true),
('N0008H', 'Via del Campo 78', 'Genova', true),
('N0009I', 'Corso Buenos Aires 234', 'Milano', true),
('N0010J', 'Via Nazionale 156', 'Roma', true),
('N0011K', 'Via Chiaia 89', 'Napoli', true),
('N0012L', 'Fondamenta Nuove 23', 'Venezia', true),
('N0013M', 'Via Po 67', 'Torino', true),
('N0014N', 'Via Calzaiuoli 34', 'Firenze', true),
('N0015O', 'Via Rizzoli 78', 'Bologna', true);


-- Inserimento orari dei negozi  
INSERT INTO orario VALUES 
-- Negozio N0001A Milano
('N0001A', 1, '09:00', '19:30'),
('N0001A', 2, '09:00', '19:30'),
('N0001A', 3, '09:00', '19:30'),
('N0001A', 4, '09:00', '19:30'),
('N0001A', 5, '09:00', '19:30'),
('N0001A', 6, '09:00', '20:00'),
('N0001A', 0, '10:00', '18:00'),

-- Negozio N0002B Roma
('N0002B', 1, '08:30', '19:00'),
('N0002B', 2, '08:30', '19:00'),
('N0002B', 3, '08:30', '19:00'),
('N0002B', 4, '08:30', '19:00'),
('N0002B', 5, '08:30', '19:00'),
('N0002B', 6, '09:00', '20:30'),

-- Negozio N0003C Napoli
('N0003C', 1, '09:30', '19:00'),
('N0003C', 2, '09:30', '19:00'),
('N0003C', 3, '09:30', '19:00'),
('N0003C', 4, '09:30', '19:00'),
('N0003C', 5, '09:30', '19:00'),
('N0003C', 6, '09:30', '20:00'),
('N0003C', 0, '10:30', '18:30'),

-- Negozio N0004D Venezia
('N0004D', 1, '10:00', '18:30'),
('N0004D', 2, '10:00', '18:30'),
('N0004D', 3, '10:00', '18:30'),
('N0004D', 4, '10:00', '18:30'),
('N0004D', 5, '10:00', '18:30'),
('N0004D', 6, '10:00', '19:00'),
('N0004D', 0, '11:00', '17:30'),

-- Negozio N0005E Torino
('N0005E', 1, '09:00', '19:00'),
('N0005E', 2, '09:00', '19:00'),
('N0005E', 3, '09:00', '19:00'),
('N0005E', 4, '09:00', '19:00'),
('N0005E', 5, '09:00', '19:00'),
('N0005E', 6, '09:00', '19:30'),

-- Altri negozi con orari simili
('N0006F', 1, '09:15', '19:15'),
('N0006F', 2, '09:15', '19:15'),
('N0006F', 3, '09:15', '19:15'),
('N0006F', 4, '09:15', '19:15'),
('N0006F', 5, '09:15', '19:15'),
('N0006F', 6, '09:15', '20:00'),

('N0007G', 1, '08:45', '18:45'),
('N0007G', 2, '08:45', '18:45'),
('N0007G', 3, '08:45', '18:45'),
('N0007G', 4, '08:45', '18:45'),
('N0007G', 5, '08:45', '18:45'),
('N0007G', 6, '09:00', '19:30'),
('N0007G', 0, '10:00', '18:00'),

('N0008H', 1, '09:30', '18:30'),
('N0008H', 2, '09:30', '18:30'),
('N0008H', 3, '09:30', '18:30'),
('N0008H', 4, '09:30', '18:30'),
('N0008H', 5, '09:30', '18:30'),
('N0008H', 6, '09:30', '19:00'),

('N0009I', 1, '09:00', '20:00'),
('N0009I', 2, '09:00', '20:00'),
('N0009I', 3, '09:00', '20:00'),
('N0009I', 4, '09:00', '20:00'),
('N0009I', 5, '09:00', '20:00'),
('N0009I', 6, '09:00', '21:00'),
('N0009I', 0, '10:00', '19:00'),

('N0010J', 1, '08:30', '19:30'),
('N0010J', 2, '08:30', '19:30'),
('N0010J', 3, '08:30', '19:30'),
('N0010J', 4, '08:30', '19:30'),
('N0010J', 5, '08:30', '19:30'),
('N0010J', 6, '09:00', '20:30'),

('N0012L', 1, '10:30', '18:00'),
('N0012L', 2, '10:30', '18:00'),
('N0012L', 3, '10:30', '18:00'),
('N0012L', 4, '10:30', '18:00'),
('N0012L', 5, '10:30', '18:00'),
('N0012L', 6, '10:30', '18:30'),

('N0013M', 1, '09:00', '18:30'),
('N0013M', 2, '09:00', '18:30'),
('N0013M', 3, '09:00', '18:30'),
('N0013M', 4, '09:00', '18:30'),
('N0013M', 5, '09:00', '18:30'),
('N0013M', 6, '09:00', '19:00'),
('N0013M', 0, '10:30', '17:30'),

('N0014N', 1, '09:30', '19:00'),
('N0014N', 2, '09:30', '19:00'),
('N0014N', 3, '09:30', '19:00'),
('N0014N', 4, '09:30', '19:00'),
('N0014N', 5, '09:30', '19:00'),
('N0014N', 6, '09:30', '19:30'),

('N0015O', 1, '08:45', '18:45'),
('N0015O', 2, '08:45', '18:45'),
('N0015O', 3, '08:45', '18:45'),
('N0015O', 4, '08:45', '18:45'),
('N0015O', 5, '08:45', '18:45'),
('N0015O', 6, '09:00', '19:15');

-- Inserimento tessere fedeltà
INSERT INTO tessera (cliente, data_richiesta, punti, negozio)
SELECT 
    c.id,
    '2024-01-15'::date + (random() * 365)::int,
    (random() * 1000)::int,
    CASE (random() * 14)::int 
        WHEN 0 THEN 'N0001A'
        WHEN 1 THEN 'N0002B'
        WHEN 2 THEN 'N0003C'
        WHEN 3 THEN 'N0004D'
        WHEN 4 THEN 'N0005E'
        WHEN 5 THEN 'N0006F'
        WHEN 6 THEN 'N0007G'
        WHEN 7 THEN 'N0008H'
        WHEN 8 THEN 'N0009I'
        WHEN 9 THEN 'N0010J'
        WHEN 10 THEN 'N0012L'
        WHEN 11 THEN 'N0013M'
        WHEN 12 THEN 'N0014N'
        ELSE 'N0015O'
    END
FROM cliente c
WHERE random() < 0.7; -- Solo il 70% dei clienti ha una tessera

-- Inserimento prodotti
INSERT INTO prodotto VALUES 
('PA001B', 'Smartphone Galaxy', 'Smartphone Android di ultima generazione con fotocamera avanzata e display AMOLED', 'galaxy.jpg'),
('PA002C', 'iPhone Pro', 'iPhone con chip A17 Pro, fotocamere professionali e design in titanio', 'iphone.jpg'),
('PA003D', 'Laptop Gaming', 'Laptop ad alte prestazioni per gaming con RTX 4070 e processore Intel i7', 'laptop.jpg'),
('PA004E', 'Tablet iPad', 'iPad con display Liquid Retina e supporto per Apple Pencil', 'ipad.jpg'),
('PA005F', 'Cuffie Wireless', 'Cuffie Bluetooth con cancellazione attiva del rumore', 'cuffie.jpg'),
('PA006G', 'Smartwatch', 'Smartwatch fitness con GPS e monitoraggio salute 24/7', 'watch.jpg'),
('PA007H', 'Console Gaming', 'Console di nuova generazione con grafica 4K e SSD ultra veloce', 'console.jpg'),
('PA008I', 'TV OLED 55"', 'Televisore OLED 4K HDR con tecnologia AI e smart TV integrata', 'tv.jpg'),
('PA009J', 'Fotocamera Mirrorless', 'Fotocamera digitale professionale con obiettivo intercambiabile', 'camera.jpg'),
('PA010K', 'Speaker Bluetooth', 'Altoparlante portatile impermeabile con audio a 360 gradi', 'speaker.jpg'),
('PB001L', 'Frigorifero Smart', 'Frigorifero intelligente No Frost con dispenser acqua e ghiaccio', 'frigo.jpg'),
('PB002M', 'Lavatrice 10kg', 'Lavatrice a carica frontale con tecnologia vapore e app controllo', 'lavatrice.jpg'),
('PB003N', 'Aspirapolvere Robot', 'Robot aspirapolvere con mappatura laser e svuotamento automatico', 'robot.jpg'),
('PB004O', 'Microonde Grill', 'Forno a microonde con funzione grill e cottura combinata', 'micro.jpg'),
('PB005P', 'Macchina Caffè', 'Macchina caffè automatica con macinacaffè integrato', 'caffe.jpg'),
('PC001Q', 'Divano 3 Posti', 'Divano in tessuto con struttura in legno massello e cuscini removibili', 'divano.jpg'),
('PC002R', 'Armadio 6 Ante', 'Armadio guardaroba con specchio centrale e ripiani regolabili', 'armadio.jpg'),
('PC003S', 'Tavolo Estensibile', 'Tavolo da pranzo allungabile in legno rovere per 8 persone', 'tavolo.jpg'),
('PC004T', 'Letto Matrimoniale', 'Letto con testiera imbottita e contenitore sottoletto', 'letto.jpg'),
('PC005U', 'Scrivania Ufficio', 'Scrivania ergonomica con cassettiera e gestione cavi', 'scrivania.jpg'),
('PD001V', 'T-shirt Cotton', 'Maglietta in cotone 100% organico disponibile in vari colori', 'tshirt.jpg'),
('PD002W', 'Jeans Slim Fit', 'Jeans elasticizzati vestibilità slim in denim premium', 'jeans.jpg'),
('PD003X', 'Giacca Invernale', 'Piumino leggero e caldo con cappuccio removibile', 'giacca.jpg'),
('PD004Y', 'Scarpe Running', 'Scarpe da corsa con suola ammortizzante e tomaia traspirante', 'running.jpg'),
('PD005Z', 'Borsa Pelle', 'Borsa a tracolla in pelle genuina con scomparti multipli', 'borsa.jpg'),
('PE001A', 'Set Pentole', 'Set 7 pezzi pentole antiaderenti con manici ergonomici', 'pentole.jpg'),
('PE002B', 'Robot Cucina', 'Robot da cucina multifunzione con 15 accessori inclusi', 'robot_cucina.jpg'),
('PE003C', 'Servizio Piatti', 'Servizio di piatti in porcellana per 12 persone', 'piatti.jpg'),
('PE004D', 'Frullatore Power', 'Frullatore ad alta potenza per smoothie e zuppe', 'frullatore.jpg'),
('PE005E', 'Tostapane 4 Fette', 'Tostapane digitale con 7 livelli di tostatura', 'tostapane.jpg');

-- Inserimento fornitori
INSERT INTO fornitore VALUES 
('12345678901', 'Milano', 'Via Industria 45'),
('23456789012', 'Roma', 'Zona Industriale 67'),
('34567890123', 'Napoli', 'Via Commercio 23'),
('45678901234', 'Torino', 'Corso Industria 89'),
('56789012345', 'Bologna', 'Via Logistica 12'),
('67890123456', 'Firenze', 'Zona Artigianale 34'),
('78901234567', 'Genova', 'Porto Industriale 56'),
('89012345678', 'Venezia', 'Isola Industriale 78'),
('90123456789', 'Bari', 'Zona ASI 90'),
('01234567890', 'Palermo', 'Via Industriale 123'),
('11223344556', 'Catania', 'Contrada Industriale 45'),
('22334455667', 'Verona', 'Quadrante Europa 67'),
('33445566778', 'Padova', 'Zona Industriale Sud 89'),
('44556677889', 'Brescia', 'Via delle Industrie 12'),
('55667788990', 'Modena', 'Polo Industriale 34');

-- Inserimento magazzino (prodotti presso fornitori)
INSERT INTO magazzino VALUES 
('PA001B', '12345678901', 650.00, 150),
('PA001B', '23456789012', 645.00, 200),
('PA002C', '12345678901', 1200.00, 80),
('PA002C', '34567890123', 1190.00, 120),
('PA003D', '45678901234', 1800.00, 50),
('PA003D', '56789012345', 1750.00, 75),
('PA004E', '12345678901', 580.00, 100),
('PA004E', '67890123456', 575.00, 90),
('PA005F', '78901234567', 180.00, 300),
('PA005F', '89012345678', 175.00, 250),
('PA006G', '90123456789', 320.00, 180),
('PA006G', '01234567890', 315.00, 160),
('PA007H', '11223344556', 550.00, 40),
('PA007H', '22334455667', 545.00, 60),
('PA008I', '33445566778', 1400.00, 30),
('PA008I', '44556677889', 1380.00, 45),
('PA009J', '55667788990', 2200.00, 25),
('PA009J', '12345678901', 2180.00, 35),
('PA010K', '23456789012', 120.00, 400),
('PA010K', '34567890123', 115.00, 350),
('PB001L', '45678901234', 850.00, 60),
('PB001L', '56789012345', 840.00, 80),
('PB002M', '67890123456', 480.00, 90),
('PB002M', '78901234567', 475.00, 110),
('PB003N', '89012345678', 380.00, 70),
('PB003N', '90123456789', 375.00, 85),
('PB004O', '01234567890', 220.00, 150),
('PB004O', '11223344556', 215.00, 180),
('PB005P', '22334455667', 680.00, 45),
('PB005P', '33445566778', 675.00, 55),
('PC001Q', '44556677889', 1200.00, 40),
('PC001Q', '55667788990', 1180.00, 50),
('PC002R', '12345678901', 950.00, 35),
('PC002R', '23456789012', 940.00, 45),
('PC003S', '34567890123', 780.00, 25),
('PC003S', '45678901234', 770.00, 35),
('PC004T', '56789012345', 650.00, 60),
('PC004T', '67890123456', 640.00, 70),
('PC005U', '78901234567', 420.00, 80),
('PC005U', '89012345678', 415.00, 90),
('PD001V', '90123456789', 25.00, 500),
('PD001V', '01234567890', 24.00, 600),
('PD002W', '11223344556', 75.00, 300),
('PD002W', '22334455667', 73.00, 350),
('PD003X', '33445566778', 150.00, 200),
('PD003X', '44556677889', 148.00, 250),
('PD004Y', '55667788990', 120.00, 180),
('PD004Y', '12345678901', 118.00, 220),
('PD005Z', '23456789012', 95.00, 160),
('PD005Z', '34567890123', 93.00, 190),
('PE001A', '45678901234', 180.00, 120),
('PE001A', '56789012345', 175.00, 140),
('PE002B', '67890123456', 450.00, 80),
('PE002B', '78901234567', 445.00, 100),
('PE003C', '89012345678', 120.00, 200),
('PE003C', '90123456789', 118.00, 180),
('PE004D', '01234567890', 85.00, 250),
('PE004D', '11223344556', 83.00, 280),
('PE005E', '22334455667', 65.00, 300),
('PE005E', '33445566778', 63.00, 320);

-- Inserimento inventario negozi
INSERT INTO inventario VALUES 
-- Negozio N0001A Milano
('PA001B', 'N0001A', 699.00, 45),
('PA002C', 'N0001A', 1299.00, 25),
('PA003D', 'N0001A', 1899.00, 15),
('PA004E', 'N0001A', 629.00, 35),
('PA005F', 'N0001A', 199.00, 80),
('PA006G', 'N0001A', 349.00, 60),
('PA007H', 'N0001A', 599.00, 12),
('PA008I', 'N0001A', 1499.00, 8),
('PA009J', 'N0001A', 2399.00, 6),
('PA010K', 'N0001A', 139.00, 120),
('PB001L', 'N0001A', 899.00, 18),
('PB002M', 'N0001A', 529.00, 25),
('PB003N', 'N0001A', 419.00, 20),
('PB004O', 'N0001A', 249.00, 40),
('PB005P', 'N0001A', 729.00, 15),

-- Negozio N0002B Roma
('PA001B', 'N0002B', 689.00, 50),
('PA002C', 'N0002B', 1289.00, 30),
('PA004E', 'N0002B', 619.00, 40),
('PA005F', 'N0002B', 189.00, 90),
('PA006G', 'N0002B', 339.00, 70),
('PA010K', 'N0002B', 129.00, 130),
('PB001L', 'N0002B', 879.00, 22),
('PB002M', 'N0002B', 519.00, 30),
('PB004O', 'N0002B', 239.00, 45),
('PC001Q', 'N0002B', 1299.00, 12),
('PC002R', 'N0002B', 999.00, 10),
('PC004T', 'N0002B', 699.00, 18),
('PD001V', 'N0002B', 29.00, 200),
('PD002W', 'N0002B', 79.00, 150),
('PD003X', 'N0002B', 159.00, 80),

-- Negozio N0003C Napoli
('PA001B', 'N0003C', 679.00, 40),
('PA005F', 'N0003C', 179.00, 70),
('PA006G', 'N0003C', 329.00, 50),
('PA010K', 'N0003C', 119.00, 100),
('PB002M', 'N0003C', 509.00, 28),
('PB003N', 'N0003C', 399.00, 25),
('PB005P', 'N0003C', 699.00, 12),
('PC001Q', 'N0003C', 1279.00, 8),
('PC003S', 'N0003C', 819.00, 6),
('PC005U', 'N0003C', 459.00, 22),
('PD001V', 'N0003C', 27.00, 180),
('PD002W', 'N0003C', 77.00, 120),
('PD004Y', 'N0003C', 129.00, 90),
('PE001A', 'N0003C', 199.00, 35),
('PE002B', 'N0003C', 489.00, 20),

-- Altri negozi con inventari ridotti
('PA001B', 'N0004D', 695.00, 35),
('PA005F', 'N0004D', 185.00, 60),
('PA010K', 'N0004D', 125.00, 80),
('PB002M', 'N0004D', 515.00, 20),
('PC001Q', 'N0004D', 1289.00, 10),
('PD001V', 'N0004D', 28.00, 150),

('PA001B', 'N0005E', 685.00, 42),
('PA006G', 'N0005E', 335.00, 55),
('PB001L', 'N0005E', 885.00, 16),
('PC002R', 'N0005E', 989.00, 12),
('PD002W', 'N0005E', 75.00, 140),
('PE001A', 'N0005E', 195.00, 30),

('PA005F', 'N0006F', 195.00, 75),
('PA010K', 'N0006F', 135.00, 110),
('PB004O', 'N0006F', 245.00, 35),
('PC005U', 'N0006F', 449.00, 25),
('PD003X', 'N0006F', 155.00, 70),
('PE003C', 'N0006F', 129.00, 60),

('PA001B', 'N0007G', 675.00