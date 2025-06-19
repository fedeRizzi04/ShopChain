


create table giorno(
    giorno integer primary key,
    check (giorno in (0, 1, 2, 3, 4, 5, 6))
);

create table cliente(
    id uuid primary key default get_random_uuid(),
    CF char(16) unique not null, 
    nome varchar(30) not null,
    cognome varchar(30) not null, 
    via_civico varchar(100) not null, 
    citta varchar(30) not null  
); 

create table utente(
    username varchar(32) primary key,
    password text not null, 
    disabilitato boolean not null default false,
    cliente uuid references cliente(id) on update cascade on delete cascade
);


create table negozio(
    codice uuid primary key default get_random_uuid(),
    via_civico varchar(100) not null,
    citta varchar(30) not null, 
    attivo boolean not null default true
);

create table orario(
    negozio uuid references negozio(codice) on update cascade on delete cascade,
    giorno integer references giorno(giorno), 
    apertura time(0) not null,
    chiusura time(0) not null,
    check(chiusura > apertura) 
);


create table tessera(
    cliente uuid primary key references cliente(id) on update cascade,
    data_richiesta date not null, 
    punti integer not null, 
    negozio uuid not null references negozio(codice) on update cascade,
    check (punti >= 0) 
); 

create table ordine(
    codice uuid primary key default get_random_uuid(), 
    citta varchar(30) not null, 
    via_civico varchar(100) not null, 
    data_consegna date not null, 
    sconto integer not null, 
    cliente uuid not null references cliente(id) on update cascade,
    check (sconto in (5, 15, 30)) -- percentuale 
); 


create table prodotto(
    codice uuid primary key default get_random_uuid(),
    nome varchar(30) not null, 
    descrizione text not null, 
    immagine varchar(30)
); 

create table fornitore(
    PIVA char(11) primary key, -- pensare se mettere UUID
    citta varchar(30) not null, 
    via_civico varchar(100) not null 
);

create table fornisce(
    prodotto uuid references prodotto(codice) on update cascade, 
    fornitore char(11) references fornitore(PIVA) on update cascade on delete cascade, -- se hai messo uuid fornitore cambiare
    prezzo numeric(8, 2) not null,
    pezzi integer not null,
    check(prezzo >= 0), 
    check(pezzi >= 0), 
    primary key (prodotto, fornitore)
);

create table fattura(
    negozio uuid references negozio(codice) on update cascade, 
    fornitore char(11) references fornitore(PIVA) on update cascade, --anche qua
    prodotto uuid references prodotto(codice) on update cascade, 
    dataora timestamp, 
    pezzi integer not null, 
    totale numeric(10, 2) not null, 
    primary key(negozio, fornitore, prodotto, dataora), 
    check(pezzi > 0), 
    check(totale >= 0)
); 

create table inventario(
    prodotto uuid references prodotto(codice) on update cascade, 
    negozio uuid references negozio(codice) on update cascade, 
    prezzo numeric(8, 2) not null, 
    pezzi integer not null, 
    primary key(prodotto, negozio), 
    check(prezzo >= 0), 
    check(pezzi >= 0)
); 


create table carrello(
    cliente uuid references cliente(id) on update cascade on delete cascade, 
    negozio uuid references negozio(codice) on update cascade on delete cascade, 
    prodotto uuid references prodotto(codice) on update cascade on delete cascade, 
    pezzi integer not null, 
    primary key (cliente, negozio, prodotto), 
    check(pezzi > 0)
);


create table dettaglio(

    ordine uuid references ordine(codice) on update cascade,
    negozio uuid references negozio(codice) on update cascade, 
    prodotto uuid references prodotto(codice) on update cascade, 
    prezzoUnitario numeric(8, 2) not null, 
    pezzi integer not null,
    primary key (ordine, negozio, prodotto),
    check (prezzoUnitario >= 0), 
    check (pezzi > 0)
); 


