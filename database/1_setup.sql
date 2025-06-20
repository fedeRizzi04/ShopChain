drop schema if exists progettonegozi cascade;
create schema progettonegozi; 

set search path to progettonegozi;

-- estensione per l'hashing delle password e generazione uuid 
CREATE EXTENSION IF NOT EXISTS pgcrypto;