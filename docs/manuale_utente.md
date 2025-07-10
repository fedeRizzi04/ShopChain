# Laboratorio Basi di Dati
## Manuale utente del progetto per l'A.A 2024/2025

## 1. Dotazione software necessaria

Per poter utilizzare e provare il progetto è necessario disporre di:

- **PHP**, preferibilmente dalla versione 8+
- **PostgreSQL**, preferibilmente dalla versione 15+
- **WebServer**, va bene anche quello integrato nell'installazione di PHP

## 2. Istruzioni d'uso

Nella cartella del progetto è disponibile il dump della base di dati, precisamente il file è chiamato `database/dump/progetto_dump.sql`.

### Importazione del database

1. È necessario importare il dump in un database PostgreSQL
2. Per farlo è possibile utilizzare il seguente comando:
   ```bash
   psql -U nome_utente -d nome_db -f nome_dump.sql
   ```
   (sostituendo opportunamente i parametri)
3. Dopodichè è necessario impostare il path sullo schema `progettonegozi` (appena importato) e lanciare il seguente comando:
   ```sql
   create extension if not exists pgcrypto;
   ```
4. In questo modo verranno installate le funzioni per la generazione di uuid e hashing delle password usate all'interno del progetto

### Configurazione

A questo punto non rimane che configurare il file con le credenziali di un utente postgres con permessi opportuni (select, update e delete) sugli oggetti della base di dati.

1. È necessario recarsi al file `webapp/lib/conn_params.php`
2. Una volta aperto il file è possibile compilare opportunamente i campi richiesti, i quali saranno necessari al comando di connessione alla base di dati in fase d'uso dell'applicazione Web

### Avvio dell'applicativo

Fatto ciò è possibile avviare l'applicativo. Per farlo è necessario spostare tutto il contenuto della cartella `webapp` all'interno della cartella servita dal webserver scelto. 

In alternativa è possibile avviare il webserver integrato nell'installazione di PHP con i comandi su terminale:

```bash
cd webapp/
php -S localhost:8000
```

Recandosi tramite un browser web all'indirizzo `localhost:8000`.

## 3. Utenze dell'applicativo

Per provare l'applicativo è possibile utilizzare le seguenti utenze presenti nel dump della base di dati:

### Manager
Come account manager è possibile utilizzare:
- **username**: `manager1`
- **password**: `manager1!`

### Clienti

**Cliente senza tessera:**
- **username**: `gverdi1122`
- **password**: `gverdi`

**Cliente con tessera:**
- **username**: `mrossi8899`
- **password**: `mrossi`