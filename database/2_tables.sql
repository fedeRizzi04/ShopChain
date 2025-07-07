set search_path to progetto_negozi;

create table giorno(
    giorno integer primary key,
    check (giorno in (0, 1, 2, 3, 4, 5, 6))
);

create table cliente(
    id uuid primary key default gen_random_uuid(),
    CF char(16) unique, 
    nome varchar(30) not null,
    cognome varchar(30) not null, 
    via_civico varchar(100) not null, 
    citta varchar(30) not null  
); 

create table utente(
    id uuid primary key default gen_random_uuid(),
    username varchar(32) not null unique,
    password text not null, 
    disabilitato boolean not null default false,
    cliente uuid unique references cliente(id) on update cascade on delete cascade
);


create table negozio(
    codice char(6) primary key,
    via_civico varchar(100) not null,
    citta varchar(30) not null, 
    attivo boolean not null default true,
    responsabile varchar(50) not null,
    email varchar(50) not null, 
    check (codice ~ '^N[0-9]{4}[A-Z]'), 
    check (email ~ '^[a-zA-Z0-9._%-]+@shopchain\.com$')
);

create table orario(
    negozio char(6) references negozio(codice) on update cascade on delete cascade,
    giorno integer references giorno(giorno), 
    apertura time(0) not null,
    chiusura time(0) not null,
    primary key(negozio, giorno),
    check(chiusura > apertura) 
);


create table tessera(
    cliente uuid primary key references cliente(id) on update cascade,
    data_richiesta date not null, 
    punti integer not null, 
    negozio char(6) not null references negozio(codice) on update cascade,
    check (punti >= 0) 
); 

-- generated ... funziona solo da PostreSQL 10 in poi, se no si deve usare serial con una sequenza che parte da 1000
create table ordine(
    codice int generated always as identity (start with 1000) primary key, 
    citta varchar(30) not null, 
    via_civico varchar(100) not null, 
    data_ordine date not null, 
    data_consegna date not null, 
    totale_scontato numeric default 0 not null,
    sconto integer not null, 
    cliente uuid not null references cliente(id) on update cascade,
    check (sconto in (0, 5, 15, 30)), -- percentuale 
    check (totale_scontato >= 0 and totale_scontato <= 100),
    check (sconto <> 0 or totale_scontato = 0)
); 


create table prodotto(
    codice char(6) primary key,
    nome varchar(30) not null, 
    descrizione text not null, 
    immagine varchar, 
    check(codice ~ '^P[A-Z0-9]{5}')
); 

create table fornitore(
    PIVA char(11) primary key, 
    citta varchar(30) not null, 
    via_civico varchar(100) not null,
    nome varchar(50) not null, 
    email varchar(50) not null, 
    attivo boolean not null default true
);

create table magazzino(
    prodotto char(6) references prodotto(codice) on update cascade, 
    fornitore char(11) references fornitore(PIVA) on update cascade on delete cascade, 
    prezzo numeric(8, 2) not null,
    pezzi integer not null,
    check(prezzo >= 0), 
    check(pezzi >= 0), 
    primary key (prodotto, fornitore)
);

create table fattura(
    negozio char(6) references negozio(codice) on update cascade, 
    fornitore char(11) references fornitore(PIVA) on update cascade, 
    prodotto char(6) references prodotto(codice) on update cascade, 
    dataora timestamp, 
    data_consegna date not null,
    pezzi integer not null, 
    totale numeric(10, 2) not null, 
    numero int generated always as identity (start with 1000) unique not null, 
    primary key(negozio, fornitore, prodotto, dataora), 
    check(pezzi > 0), 
    check(totale >= 0)
); 

create table inventario(
    prodotto char(6) references prodotto(codice) on update cascade, 
    negozio char(6) references negozio(codice) on update cascade, 
    prezzo numeric(8, 2) not null, 
    pezzi integer not null, 
    primary key(prodotto, negozio), 
    check(prezzo >= 0), 
    check(pezzi >= 0)
); 


create table carrello(
    cliente uuid references cliente(id) on update cascade on delete cascade, 
    negozio char(6) references negozio(codice) on update cascade on delete cascade, 
    prodotto char(6) references prodotto(codice) on update cascade on delete cascade, 
    pezzi integer not null, 
    primary key (cliente, negozio, prodotto), 
    check(pezzi > 0)
);


create table dettaglio(

    ordine int references ordine(codice) on update cascade,
    negozio char(6) references negozio(codice) on update cascade, 
    prodotto char(6) references prodotto(codice) on update cascade, 
    prezzo_totale numeric(8, 2) not null, 
    pezzi integer not null,
    primary key (ordine, negozio, prodotto),
    check (prezzo_totale >= 0), 
    check (pezzi > 0)
); 

create table categoria(

    codice char(4) primary key,
    nome varchar(30) unique not null,
    check(codice ~ '^C[A-Z0-9]{3}')
);

create table classificazione(

    prodotto char(6) references prodotto(codice) on update cascade on delete cascade,
    categoria char(4) references categoria(codice) on update cascade on delete cascade,
    primary key (prodotto, categoria)
); 


