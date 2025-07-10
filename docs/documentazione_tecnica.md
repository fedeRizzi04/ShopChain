# Laboratorio Basi di Dati
## Documentazione tecnica del progetto per l'A.A 2024/2025

## Indice
1. [Introduzione](#1-introduzione)
2. [Schema concettuale (ER)](#2-schema-concettuale-er)
   - 2.1 [Considerazioni sulle scelte progettuali](#21-considerazioni-sulle-scelte-progettuali)
   - 2.2 [Ristrutturazione del modello ER e considerazioni](#22-ristrutturazione-del-modello-er-e-considerazioni)
3. [Schema logico (relazionale)](#3-schema-logico-relazionale)
   - 3.1 [Spiegazione delle scelte progettuali](#31-spiegazione-delle-scelte-progettuali)
   - 3.2 [Commento sull'implementazione delle tabelle](#32-commento-sullimplementazione-delle-tabelle)
4. [Oggetti della base di dati, base di dati attiva](#4-oggetti-della-base-di-dati-base-di-dati-attiva)
   - 4.1 [Viste e viste materializzate](#41-viste-e-viste-materializzate)
   - 4.2 [Funzioni](#42-funzioni)
   - 4.3 [Trigger](#43-trigger)
5. [Prove di funzionamento](#5-prove-di-funzionamento)
   - 5.1 [Funzionalità per i clienti](#51-funzionalità-per-i-clienti)
     - 5.1.1 [Aggiunta prodotti al carrello e visualizzazione](#511-aggiunta-prodotti-al-carrello-e-visualizzazione)
     - 5.1.2 [Visualizzazione ordini e account](#512-visualizzazione-ordini-e-account)
   - 5.2 [Funzionalità per i manager](#52-funzionalità-per-i-manager)
     - 5.2.1 [Gestione dei negozi](#521-gestione-dei-negozi)
     - 5.2.2 [Gestione dei prodotti](#522-gestione-dei-prodotti)
     - 5.2.3 [Gestione dei clienti](#523-gestione-dei-clienti)
     - 5.2.4 [Fornitori e fatture](#524-fornitori-e-fatture)

## 1. Introduzione

Questo file contiene la documentazione di tutte le scelte di progettazione per la realizzazione della base di dati e dell'applicazione Web. Il file .zip è organizzato come segue:

• La cartella `er_logico/` contiene il modello ER della base di dati utilizzata per il progetto. Inoltre è presente anche il modello ER ristrutturato e il relativo modello logico

• La cartella `database/` contiene i file che riguardano il setup e il dump per ottenere la base di dati sviluppata. Inoltre è presente un file con la creazione di tutte le tabelle in linguaggio SQL (`2_tables.sql`), uno con tutte le funzioni Pl/pgSQL sviluppate (`3_functions.sql`), uno con tutti i trigger (`4_triggers.sql`) e uno con le viste e le viste materializzate utilizzate (`5_views.sql`)

• La cartella `webapp/` contiene gli script PHP sviluppati per quanto concerne l'applicazione Web. Essa si divide in due parti principali, ovvero le funzionalità per il cliente (nella cartella `customer/`) e quelle per il manager (nella cartella `manager/`)

## 2. Schema concettuale (ER)

<figure style="text-align: center;">
    <img src="imgs/1.png" alt="Schema ER" width="600">
    <figcaption>Figura 1</figcaption>
</figure>

Se lo schema ER non è visibile in modo chiaro è possibile farlo aprendo il file `er_logico/diagramma_ER.html` presente nella cartella di questo file.

### 2.1 Considerazioni sulle scelte progettuali

Le entità principali del progetto sono **Negozio**, **Cliente**, **Fornitore** e **Prodotto**, in quanto le più importanti associazioni riguardano queste entità. Le scelte principali della progettazione sono descritte in seguito.

• **Magazzino di fornitori e negozi**: per quanto riguarda la disponibilità e il prezzo di un certo prodotto di negozi e fornitori, poichè ogni negozio e ogni fornitore può vendere un prodotto ad un prezzo differente, viene usata un'associazione (molti a molti) differente tra Prodotto e Negozio (Inventario) e tra Prodotto e Fornitore (Magazzino)
  - In questo modo il prezzo e la disponibilità di un prodotto non è una proprietà del prodotto stesso, ma della relazione tra un prodotto e il negozio o il fornitore

• **Fatture tra negozi e fornitori**: i negozi si riforniscono grazie ai fornitori e per registrare ciò viene utilizzata una relazione ternaria (molti a molti) tra Negozio, Fornitore e Prodotto chiamata Fattura
  - Un record di Fattura registra l'approvvigionamento di un singolo prodotto in una data quantità da parte dei negozi verso i fornitori. In questo modo un ordine di un negozio verso un fornitore è composto da un solo prodotto alla volta, il che rende più semplice scegliere il fornitore secondo i requisiti imposti dalla traccia (scelta del fornitore in base al prezzo minore e alla disponibilità). Se una fattura comprendesse più prodotti alla volta, in fase di ordinazione bisognerebbe scegliere il fornitore adatto per ogni prodotto da ordinare, il che implicherebbe il dover gestire ordini in cui un prodotto su tutti quelli presenti non possono essere riforniti

• **Ordini da parte dei clienti**: per quanto riguarda le ordinazioni dei clienti verso i negozi è presente un'associazione ternaria (molti a molti) Carrello tra Negozio, Cliente e Prodotto che memorizza i prodotti (con la relativa quantità) nella lista dei desideri dei clienti. Il prezzo dei prodotti è determinato dalla relazione (spiegata precedentemente) tra Prodotto e Negozio
  - Per memorizzare gli ordini confermati dai clienti è presente un'entità Ordine, in relazione uno a molti con Cliente. Tale entità è poi coinvolta in un'associazione ternaria (molti a molti) con Negozio e Prodotto (chiamata Dettaglio) che mira a memorizzare i prodotti (con le relative quantità e prezzi) ordinati dal cliente in un dato ordine. In questo caso il prezzo è necessario memorizzarlo in quanto è possibile che un negozio cambi il prezzo di un prodotto nel tempo.

L'entità Ordine memorizza anche un eventuale sconto applicato dal cliente sul relativo ordine. Questa progettazione rende semplice la transizione dei prodotti venduti dai negozi nel carrello dell'utente verso il dettaglio di un ordine

• **Tessere**: per quanto riguarda le tessere è presente un'entità debole apposita (Tessera). Un'altra possibilità sarebbe stata un'associazione tra Negozio e Cliente, che però risulterebbe uno a molti in quanto un cliente può aprire al massimo una tessera. Tale progettazione avrebbe bisogno di una chiave esterna in Cliente, la quale non avrebbe il vincolo di non nullità poichè un cliente potrebbe non avere una tessera. Potenzialmente ci sarebbero stati degli sprechi di memoria a causa di molti record con tale chiave esterna nulla. Per evitare ciò è stata quindi scelta un'entità debole con Cliente (in questo modo avendo come chiave l'id di un cliente esso può avere una sola tessera)

• **Utenze**: per quanto riguarda le utenze è presente una gerarchia di generalizzazione. Un utente può essere un cliente, e in tal caso è associato con un'istanza della tabella Cliente, oppure può essere un manager. La gerarchia è totale, in quanto non sono presenti altre tipologie di utenze, ed è esclusiva in quanto un utente cliente non può essere anche un manager e viceversa.

La ristrutturazione di questa gerarchia verrà spiegata nella sezione apposita

### 2.2 Ristrutturazione del modello ER e considerazioni

<figure style="text-align: center;">
    <img src="imgs/3.png" alt="Schema ER ristrutturato" width="600">
    <figcaption>Figura 2</figcaption>
</figure>

Il modello ER ristrutturato è visibile in Figura 2. Nel caso in cui non sia visibile in modo chiaro è possibile aprire il file `er_logico/diagramma_ER_ristrutturato.html` nella cartella di questo file.

Le motivazioni della ristrutturazione sono le seguenti:

• **Gerarchia di generalizzazione**: per quanto riguarda la gerarchia degli utenti è stata scelta la strategia di accorpamento verso l'alto. Questo perchè le entità figlie di Utente non hanno attributi ed è presente solo una relazione tra AppCliente e Cliente
  - Non è stata trasformata in modo classico questa gerarchia, ovvero con un attributo tipo nell'entità padre per sapere se l'utente è un manager o un cliente. Poichè, se l'utente è un cliente, deve obbligatoriamente avere un record di Cliente associato, allora è stato deciso di modellare l'associazione uno a uno tra Utente e Cliente (ereditata da Utente per via dell'accorpamento) usando una chiave esterna in Utente (è possibile visionare ciò nel modello logico).

A questo punto se tale chiave esterna è NULL vuol dire che l'utente è un manager, altrimenti è un cliente

**Figura 2: Schema ER ristrutturato**

• **Nuovo identificatore per categoria**: è stato aggiunto un attributo codice all'entità Categoria. Questa ristrutturazione riguarda le prestazioni della base di dati per quanto concerne le operazioni di join. L'attributo nome sarà una stringa (varchar) a volte anche molto lunga (si consideri la categoria "Latte, latticini e uova") e ciò rende le operazioni di join più lente se la chiave primaria usata è l'attributo nome
  - Per questo motivo è stato introdotto l'attributo codice (che nell'implementazione delle tabelle della base di dati è un char(4)) il quale rende i join tra Categoria e Classificazione meno pesanti. La progettazione concettuale precedente non è comunque stata ignorata, infatti nome avrà il vincolo unique nello schema relazionale (si veda `database/2_tables.sql`)

• **Aggiunta di id per cliente e utente**: anche per le entità Cliente ed Utente è stato aggiunto un identificatore, che verrà usato come chiave primaria. In questo caso il tipo di questo identificatore sarà uuid e le motivazioni sono le seguenti:
  - Un utente o un manager potrebbe inserire un codice fiscale di un utente in maniera errata. Usare il codice fiscale come chiave primaria vorrebbe dire usare un attributo soggetto a potenziali errori di battitura, e in caso di correzione bisognerebbe applicare tale correzione in cascata a tutte le tabelle referenzianti, appesantendo la modifica. Inoltre usare come chiave primaria il codice fiscale, il quale è un'informazione accessibile a tutti, è poco sicuro.

Il tipo uuid è inoltre generabile casualmente (tramite una funzione dell'estensione pgcrypto), il che facilita gli inserimenti nelle tabelle del database. Inoltre per quanto riguarda la tabella Utente, l'username è un attributo che è stato previsto avente tipo char(32). Il tipo uuid occupa 16 byte ed è quindi meno pesante utilizzare esso per eventuali indici primari.

## 3. Schema logico (relazionale)

A seguito della ristrutturazione, la traduzione dal modello concettuale ristrutturato al modello logico è la seguente:

**Giorno**(___giorno___)

**Cliente**(___id___, cf, nome, cognome, via_civico, citta)

**Utente**(___username___, password, disabilitato, cliente*)

**Negozio**(___codice___, via_civico, citta, attivo, responsabile, email)

**Orario**(___negozio, giorno___, apertura, chiusura)

**Tessera**(___cliente___, data_richiesta, punti, negozio)

**Ordine**(___codice___, citta, via_civico, data_ordine, data_consegna, sconto, totale_scontato, cliente)

**Prodotto**(___codice___, nome, descrizione, immagine*)

**Fornitore**(___piva___, citta, via_civico, email, attivo)

**Magazzino**(___prodotto, fornitore___, prezzo, pezzi)

**Fattura**(___negozio, fornitore, prodotto, dataora___, pezzi, totale, data_consegna, numero)

**Inventario**(___prodotto, negozio___, prezzo, pezzi)

**Carrello**(___cliente, negozio, prodotto___, pezzi)

**Dettaglio**(___ordine, negozio, prodotto___, prezzo_totale, pezzi)

**Categoria**(___codice___, nome)

**Classificazione**(___prodotto, categoria___)

**Vincoli di Integrità Referenziale**

Utente.cliente → Cliente.id

Orario.negozio → Negozio.codice

Orario.giorno → Giorno.giorno

Tessera.cliente → Cliente.id

Tessera.negozio → Negozio.codice

Ordine.cliente → Cliente.id

Fornisce.fornitore → Fornitore.PIVA

Fornisce.prodotto → Prodotto.codice

Fattura.negozio → Negozio.codice

Fattura.fornitore → Fornitore.PIVA

Fattura.prodotto → Prodotto.codice

Inventario.negozio → Negozio.codice

Inventario.prodotto → Prodotto.codice

Carrello.cliente → Cliente.id

Carrello.negozio → Negozio.codice

Carrello.prodotto → Prodotto.codice

Dettaglio.ordine → Ordine.codice

Dettaglio.negozio → Negozio.codice

Dettaglio.prodotto → Prodotto.codice

Classificazione.prodotto → Prodotto.codice

Classificazione.categoria → Categoria.codice

### 3.1 Spiegazione delle scelte progettuali

La traduzione da modello ER ristrutturato a modello logico è standard, tranne per le seguenti scelte:

• **Traduzione dell'associazione Fattura**: l'associazione Fattura non è stata tradotta utilizzando come chiave primaria solo l'insieme delle chiavi delle entità coinvolte nell'associazione molti a molti, ma anche l'attributo dataora in aggiunta
  - Questo perchè senza l'aggiunta di tale attributo nella chiave sarebbe stato possibile per un negozio ordinare un prodotto da un dato fornitore solo una volta. In questo modo un acquisto del genere può essere fatto più volte, basta che la data e l'ora di acquisto siano diverse

### 3.2 Commento sull'implementazione delle tabelle

Come detto in precedenza, nel file `database/2_tables.sql` è presente la creazione di ogni tabella dello schema della base di dati. Di seguito alcuni commenti su tali tabelle:

• **Tabella giorno**: tale tabella contiene solo un intero, il quale con un vincolo di check viene controllato che sia tra 0 e 6. Questi numeri indicano univocamente un giorno della settimana (1 → lunedì, ..., 6 → domenica)
  - Questa implementazione permette di non usare un trigger per controllare che un negozio sia in relazione con al più 7 giorni della settimana (per indicarne gli orari di apertura e chiusura) in quanto la tabella giorno ammette al più 7 record

• **Uso di uuid**: come accennato in precedenza, gli attributi id delle tabelle utente e cliente sono di tipo uuid. In questo modo è possibile generare automaticamente dei valori per tali attributi con la funzione `gen_random_uuid()`. Inoltre l'uso di questo tipo di dato è stato preferito ad un intero auto-incrementante (per esempio serial) in quanto a partire dall'id di un cliente o di un utente, incrementandolo, non è possibile risalire all'id di un altro cliente o utente

• **Codici di negozi, prodotti e fornitori**: per il codice identificativo di negozi, prodotti e fornitori è stata usata la seguente regola:
  - Il codice deve iniziare con la lettera maiuscola della tabella su cui è definito (per esempio nella tabella negozio il codice inizia per N), devono seguire 4 cifre numeriche e terminare con una lettera maiuscola dell'alfabeto. Questo è controllato con un vincolo di check per ogni tabella attraverso l'uso di espressioni regolari

• **Gestione del numero degli ordini**: per memorizzare il codice di un ordine o il numero di una fattura viene utilizzato il tipo, con dati parametri, `int generated always as identity (start with 1000)`. In questo caso viene creata una sequenza, che parte da 1000, che ad ogni inserimento nella tabella aumenta il valore precedentemente inserito per tale attributo, rendendo l'inserimento per l'attributo automatico

• **Memorizzazione delle password**: le password non sono memorizzate in chiaro, ma viene utilizzata la funzione di hashing crypt dell'estensione pgcrypto come funzione crittografica per memorizzare le password. E' stata preferita questa funzione rispetto ad MD5, per esempio, perchè quest'ultima non è più considerata una funzione crittografica sicura

• **Memorizzazione dello sconto**: un cliente può decidere, se ha abbastanza punti sulla tessera, di applicare uno sconto al proprio ordine. Questo sconto è memorizzato nella tabella ordine ed è un numero compreso nell'insieme {0, 5, 15, 30}. Tali numeri indicano le percentuali di sconto che è possibile applicare ad un ordine. Questo valore verrà utilizzato poi da un trigger per applicare realmente lo sconto all'ordine (spiegato nell'apposita sezione)

## 4. Oggetti della base di dati, base di dati attiva

In questa sezione verranno descritte le scelte implementative riguardanti gli oggetti della base di dati, quali funzioni, trigger, viste e viste materializzate.

### 4.1 Viste e viste materializzate

L'implementazione delle viste e delle viste materializzate utilizzate è disponibile tramite il file, nella cartella del progetto, `database/5_views.sql`. E' stata realizzata una vista e una vista materializzata.

• **Clienti aventi una tessera con più di 300 punti**: la traccia richiede di mantenere un elenco aggiornato dei clienti che hanno una tessera fedeltà con un saldo superiore a 300 punti (requisito Saldi punti). Per realizzare questa richiesta è stata utilizzata una vista (chiamata `clienti_sopra_300_punti`) che memorizza una query la quale restituisce le informazioni sui clienti, tessera e negozio in cui è stata rilasciata la tessera per tutti quei clienti che possiedono una tessera con più di 300 punti
  - E' stata scelta una vista al posto che una vista materializzata perchè è plausibile che ci sia un grande flusso di acquisti da gestire rispetto alle richieste di visualizzare i clienti con tessere con più di 300 punti (da parte dei manager). Questo vuol dire che se venisse usata una vista materializzata, ad ogni acquisto che fa aumentare i punti di una tessera, e tali punti superano i 300 (oppure viene applicato uno sconto e da sopra 300 punti si passa ad un valore inferiore), dovrebbe essere opportunamente aggiornata e tenuta avente dati coerenti (attraverso trigger con opportuni comandi di refresh). Poichè gli acquisti sono molti è plausibile che il carico per mantenere aggiornata un'eventuale vista materializzata sia più elevato rispetto a calcolare, ogni volta che viene richiesto, la query necessaria alla visualizzazione dei clienti con tessere con più di 300 punti (poichè è plausibile che non venga richiesto un gran numero di volte durante la giornata)

• **Tessere aperte in negozi chiusi**: la tabella negozio ha un attributo chiamato attivo il quale determina il fatto che un negozio sia in attività o meno. Tramite la tabella tessera è facile con una query sapere quali tessere sono state aperte in negozi attualmente chiusi. Per questa richiesta (requisito Mantenimento storico tessere) è stata predisposta una vista materializzata (chiamata `tessere_negozi_chiusi`) che mantiene le tessere aperte da negozi chiusi. Tali tessere rimarranno comunque attive in quanto i negozi chiusi verranno mantenuti nel database e non sarebbe corretto chiudere una tessera ad un cliente perchè l'ha attivata in un negozio chiuso (perdendo i punti, oppure obbligandolo a recarsi in un altro negozio per riaprire una tessera). E' stata scelta una vista materializzata poichè è plausibile che venga chiuso un negozio raramente, quindi l'operazione di refresh della vista materializzata sia di conseguenza eseguita poche volte

### 4.2 Funzioni

L'implementazione delle funzioni utilizzate è disponibile tramite il file, nella cartella del progetto, `database/3_functions.sql`. Di seguito una esauriente descrizione per ognuna.

• **`lista_tesserati_negozio`**: questa funzione prende come parametro il codice di un negozio N e restituisce le informazioni relative ai clienti (compreso l'eventuale username) che hanno aperto la tessera nel negozio N. Questa funzione risponde al requisito Lista tesserati

• **`ordini_fornitore`**: questa funzione prende come parametro l'identificatore di un fornitore e restituisce tutte le fatture associate a tale fornitore (quindi tutti gli ordini di negozi presso tale fornitore). Questa funzione risponde al requisito Storico ordini a fornitori

• **`ordine_negozio_prodotto_fornitore`**: questa funzione prende come parametro il codice di un negozio, il codice di un prodotto e un numero intero (il numero di pezzi che il negozio passato come parametro vuole ordinare del prodotto passato come parametro) e cerca di inserire nella tabella fattura un record in cui figura il negozio, il prodotto, il numero di pezzi e un fornitore. Il fornitore viene scelto in base al criterio dell'economicità (come viene richiesto dal requisito Ordine prodotti da fornitore), oltre che controllando la disponibilità del fornitore per il dato prodotto. Se esiste un fornitore con le caratteristiche adeguate allora viene inserita una fattura che associa tale fornitore al prodotto e al negozio passati come parametro, altrimenti viene lanciata un'eccezione

• **`login`**: funzione che prende come parametro un username e una password e restituisce un record della tabella utente se esiste un utente con le credenziali passate come parametro. La relazione risultante sarà vuota in tutti gli altri casi

• **`aggiorna_inserisci_carrello`**: questa funzione prende come parametro l'id di un cliente, il codice di un negozio, il codice di un prodotto e un numero (indicante i pezzi da aggiungere al carrello) e aggiunge al carrello dell'utente il prodotto del negozio selezionato nella quantità desiderata. Se è già presente viene fatto un update del numero di pezzi opportuno nella tabella carrello, altrimenti viene fatto un inserimento, sempre nella tabella carrello

• **`ordine_utente_carrello`**: funzione che prende come parametro l'id di un cliente, un intero rappresentante la percentuale di sconto e una data rappresentante la data di consegna di un ordine. Viene creato un nuovo ordine associato al cliente passato come parametro (con sconto e data di consegna passati come parametro) e in seguito vengono aggiunti i dettagli (nella tabella dettaglio) dell'ordine. Viene svuotato il carrello dell'utente e associato tutto ciò che era presente all'ordine inserito precedentemente (viene chiamata questa funzione quando l'utente conferma un ordine, quindi conferma il desiderio di acquistare ciò che possiede nel carrello). A seguito degli inserimenti in dettaglio verranno attivati dei trigger (descritti successivamente) che controlleranno che i negozi hanno una disponibilità tale da permettere l'acquisto da parte del cliente dei prodotti richiesti, e se questi ultimi non lanciano eccezioni tutto andrà a buon fine. Al contrario tutta la transazione verrà annullata e sarà come se la funzione non fosse mai stata chiamata

• **`punti_tessera`**: questa funzione prende come parametro l'id di un cliente e restituisce il saldo punti sulla sua tessera. Se il cliente non possiede una tessera verrà restituito il valore −1, il quale non è ambiguo poichè è presente un vincolo di check sull'attributo punti della tabella tessera che controlla che tale attributo abbia un valore maggiore o uguale a 0

### 4.3 Trigger

L'implementazione dei trigger utilizzati è disponibile tramite il file, nella cartella del progetto, `database/4_triggers.sql`. Di seguito una esauriente descrizione per ognuno.

• **`aggiorna_punti_ordini_inserimento_trigger`**: questo trigger viene attivato dopo un inserimento nella tabella dettaglio e controlla che il cliente a cui sta venendo aggiunto un prodotto nell'ordine abbia una tessera associata. Se così fosse allora aggiorna i punti sulla tessera, aumentandoli opportunamente secondo le specifiche

• **`aggiorna_punti_ordini_aggiornamento_trigger`**: questo trigger viene attivato dopo un aggiornamento di un record della tabella dettaglio. Se il record aggiornato presenta un prezzo totale differente allora viene aggiornato il saldo punti del cliente di conseguenza, se possiede una tessera (ad esempio, se il prezzo totale è minore, vengono tolti dei punti alla tessera). Questo trigger e il precedente rispondono al requisito Aggiornamento saldo punti su tessera fedeltà
  - Non è stato predisposto un trigger che viene attivato dopo l'eliminazione di un record in dettaglio in quanto si presuppone che dopo un certo numero di anni la catena di negozi voglia fare una pulizia del database, eliminando ordini vecchi. Non sarebbe quindi corretto togliere punti alla tessera di clienti per questa ragione

• **`inserimento_sconto_ordine_trigger`**: questo trigger viene attivato prima di un inserimento nella tabella ordine e viene controllato se il record che si vuole inserire ha uno sconto diverso da 0. In tal caso si controlla che l'utente abbia una tessera e che abbia punti a sufficienza per poter applicare lo sconto scelto all'ordine. Se i controlli precedenti vanno a buon fine allora vengono decurtati i punti sulla tessera del cliente in proporzione allo sconto applicato, altrimenti l'inserimento dell'ordine viene impedito

• **`aggiornamento_inventario_trigger`**: questo trigger viene attivato prima di un inserimento nella tabella dettaglio. Questo inserimento mira ad associare un prodotto di un dato negozio in una certa quantità ad un ordine di un cliente. Viene prima di tutto controllato che il negozio abbia una quantità sufficiente del prodotto scelto e in tal caso viene aggiornata la disponibilità del negozio per tale prodotto (poichè dovrà essere aggiunto tale dettaglio nell'ordine del cliente). Dopodichè viene controllato se all'ordine a cui viene associato questo dettaglio è applicato uno sconto. In tal caso viene aggiornato il prezzo di questo dettaglio di ordine di conseguenza. Viene controllato che lo sconto applicato a questo dettaglio non superi i 100 euro, e se così non fosse viene applicato solo uno sconto per raggiungere i 100 euro di sconto (oppure non applicato se sono già stati raggiunti). Viene aggiornato poi il totale scontato dell'ordine a cui viene associato il dettaglio. Questo trigger e il precedente rispondono al requisito Applicazione sconto sulla spesa (oltre a mantenere coerente la disponibilità dei prodotti nei negozi a seguito di ordini dei clienti)

• **`aggiornamento_magazzino_fornitori_trigger`**: questo trigger viene attivato prima di un inserimento nella tabella fattura. Tale inserimento individua un ordine da parte di un negozio verso un fornitore di un certo prodotto in una data quantità. Questo trigger controlla che il fornitore abbia una disponibilità sufficiente per soddisfare la richiesta del negozio, e in tal caso viene diminuita tale disponibilità di conseguenza e aggiornata quella del negozio per il prodotto scelto. Se i controlli precedenti non vengono soddisfatti allora viene annullato l'inserimento. Questo trigger risponde al requisito Aggiornamento disponibilità prodotti dai fornitori

• **`soft_delete_negozio_trigger`**: questo trigger viene attivato prima di un'eliminazione nella tabella negozio. Siccome è necessario mantenere le tessere associate a negozi chiusi, e per fare ciò è stata predisposta una vista materializzata la quale viene popolata attraverso una query sulla tabella tessera, non è possibile eliminare un negozio. Questo perchè se venisse eliminato un negozio allora andrebbero eliminate tutte le tessere ad esso associate. Inoltre andrebbero eliminate tutti gli ordini e le fatture associate a tale negozio, il che sarebbe un danno per la catena di negozi. Per questi motivi non viene eliminato il negozio, ma viene semplicemente impostato a false l'attributo attivo del negozio da eliminare (se non era già così impostato), annullando l'eliminazione

• **`soft_delete_fornitore_trigger`**: questo trigger ha la stessa funzione del trigger precedente, ma per quanto riguarda la tabella fornitore. Le motivazioni sono esattamente le stesse (tranne quelle sulle tessere in quanto non sono presenti tessere associate a fornitori)

• **`refresh_aggiornamento_negozio_trigger`**: questo trigger viene attivato dopo un un update nella tabella negozio. Viene controllato se è stato cambiato il valore dell'attributo attivo e in tal caso viene fatto un refresh della vista materializzata che contiene le tessere associate a negozi chiusi

• **`refresh_azioni_tessera_trigger`**: questo trigger viene attivato dopo inserimenti, aggiornamenti ed eliminazioni sulla tabella tessera. Ha l'obiettivo di mantenere aggiornata in modo consistente la vista materializzata che memorizza le tessere associate a negozi chiusi


# 5 Prove di funzionamento

L'applicazione Web parte con una schermata principale di login (in cui è possibile poi passare ad una schermata di registrazione di un account per un cliente) a cui possono accedere sia clienti che manager. Le funzionalità sono quindi divisi in base a questi due ruoli.

## 5.1 Funzionalità per i clienti

<figure style="text-align: center;">
    <img src="imgs/4.png"  width="350">
    <figcaption>Figura 3</figcaption>
</figure>
Una volta loggato, un cliente si trova subito nella schermata di aggiunta dei prodotti al carrello. In questa schermata visualizzerà dei filtri di ricerca (i quali possono essere anche combinati, e possono anche essere nascosti) e delle card con una descrizione di tutti i prodotti venduti da tutti i negozi. Poichè più negozi possono vendere lo stesso prodotto, nella schermata può comparire lo stesso prodotto più volte, ma con le informazioni relative al negozio che lo vende, la disponibilità e il relativo prezzo offerto.

### 5.1.1 Aggiunta prodotti al carrello e visualizzazione

<figure style="text-align: center;">
    <img src="imgs/6.png"  width="350">
    <figcaption>Figura 4</figcaption>
</figure>


Scelto un prodotto, il cliente può aggiungerlo al carrello (premendo il pulsante apposito) e gli verrà mostrata una modale con l'immagine del prodotto, la disponibilità e una scelta sul numero di pezzi da aggiungere al carrello. Cliccando sul pulsante di conferma il prodotto (con il relativo negozio associato e la quantità scelta) verrà aggiunto al carrello, e verrà mostrato un messaggio di operazione effettuata con successo.

<figure style="text-align: center;">
    <img src="imgs/5.png"  width="350">
    <figcaption>Figura 5</figcaption>
</figure>

Attraverso il pulsante Visualizza carrello della navbar del cliente, quest'ultimo può visualizzare i prodotti che ha nel carrello, come è possibile vedere in Figura 5.

Il cliente può decidere da questa pagina se modificare le quantità di prodotti nel carrello, rimuovere dei prodotti (uno singolo o tutti) oppure confermare l'ordine. Al cliente viene proposta anche una scelta sulla data di consegna (i giorni selezionabili sono prodotti da una query ricorsiva che farà visualizzare i successivi 6 giorni rispetto ai due giorni successivi al giorno corrente). Nel caso non venisse selezionato un giorno, automaticamente la consegna sarà assegnata per 5 giorni dopo quello corrente. In caso avesse punti a sufficienza, al cliente viene proposta anche una scelta sullo sconto da applicare (o non applicare).


### 5.1.2 Visualizzazione ordini e account

<figure style="text-align: center;">
    <img src="imgs/7.png"  width="350">
    <figcaption>Figura 6</figcaption>
</figure>

Cliccando sul pulsante Visualizza ordini della navbar il cliente può visualizzare tutti gli ordini che ha effettuato presso la piattaforma. Cliccando sul numero d'ordine verrà aperta una pagina di visualizzazione dei dettagli dell'ordine. In particolare sull'ordine visualizzato in Figura 5 è stato applicato uno sconto del 15%, quindi oltre ai trigger di verifica della disponibilità dei negozi per i vari prodotti dell'ordine, viene attivato anche il trigger che applica lo sconto ai singoli prodotti (come è possibile vedere in Figura 7).

<figure style="text-align: center;">
    <img src="imgs/8.png"  width="350">
    <figcaption>Figura 7</figcaption>
</figure>

Il cliente ha anche la possibilità di visionare le informazioni del suo account, come è possibile vedere in Figura 8. In particolare può visualizzare il proprio indirizzo di consegna, il quale è possibile modificare. L'ordine effettuato da un cliente avrà come indirizzo di consegna quello impostato dall'utente in questa sezione (che sarà quello impostato nel relativo record della tabella cliente). Inoltre è possibile modificare la propria password e, se posseduta, visualizzare le informazioni relative alla propria tessera.

<figure style="text-align: center;">
    <img src="imgs/9.png"  width="350">
    <figcaption>Figura 8</figcaption>
</figure>

Infine il cliente può cliccare l'ultimo pulsante della navbar, che è il pulsante di logout. Verrà così portato alla pagina di autenticazione iniziale dell'applicazione Web.

## 5.2 Funzionalità per i manager

<figure style="text-align: center;">
    <img src="imgs/10.png"  width="350">
    <figcaption>Figura 9</figcaption>
</figure>

Una volta loggato, il manager accede alla schermata iniziale, che è quella di gestione dei negozi (attivi inizialmente). Verranno visualizzate delle card con le informazioni sui negozi attivi e dei pulsanti per:

- Archiviare il negozio (viene fatta una soft delete)
- Visualizzare le fatture ad esso associate
- Mostrare il magazzino del negozio
- Mostrare i tesserati del negozio

E' possibile visualizzare anche i negozi chiusi e aggiungere negozi con gli opportuni pulsanti del dropdown menù che si vede in Figura 9.

### 5.2.1 Gestione dei negozi

<figure style="text-align: center;">
    <img src="imgs/11.png"  width="350">
    <figcaption>Figura 10</figcaption>
</figure>

Per quanto riguarda il pulsante mostra magazzino, viene visualizzata inizialmente la schermata in Figura 10, che permette di visualizzare i prodotti che sono presenti nel magazzino del negozio selezionato, con la relativa disponibilità e il prezzo impostato. E' possibile modificare il prezzo e per i soli prodotti con disponibilità nulla è possibile rimuoverli dal magazzino. Per tutti i prodotti c'è la possibilità di rifornimento, con l'apposito pulsante. Verrà mostrata una modale che chiede la quantità del dato prodotto da rifornire e in caso di conferma viene scelto il fornitore che offre il prezzo minore (e che ha disponibilità a sufficienza) grazie alla funzione ordine_negozio_prodotto_fornitore. Se tutto va a buon fine verrà inserita una fattura associata al negozio e al prodotto scelto, oltre che al fornitore scelto in base ai parametri specificati.

<figure style="text-align: center;">
    <img src="imgs/12.png"  width="350">
    <figcaption>Figura 11</figcaption>
</figure>


Tramite il pulsante aggiungi prodotti è verrà visualizzata una schermata in cui appariranno i prodotti che il negozio non ha attualmente nel magazzino (come si può notare dalla Figura 11). Sarà possibile, tramite il pulsante aggiungi al magazzino, aggiungere un prodotto al magazzino del negozio, impostandone subito il prezzo tramite una modale.

<figure style="text-align: center;">
    <img src="imgs/13.png"  width="350">
    <figcaption>Figura 12</figcaption>
</figure>


Per quanto riguarda le funzionalità mostra tesserati e visualizza fatture, semplicemente viene visualizzata una tabella con rispettivamente i tesserati del negozio e le fatture associate al negozio.

<figure style="text-align: center;">
    <img src="imgs/14.png"  width="350">
    <figcaption>Figura 13</figcaption>
</figure>

### 5.2.2 Gestione dei prodotti

<figure style="text-align: center;">
    <img src="imgs/15.png"  width="350">
    <figcaption>Figura 14</figcaption>
</figure>

Tramite il pulsante gestisci prodotti della navbar verrà visualizzata la pagina in Figura 14. E' possibile visualizzare tutti i prodotti nel database, modificarli (nome, descrizione, codice e immagine tramite una modale) e aggiungerne di nuovi tramite il pulsante inserisci nuovi prodotti (che porterà ad una pagina con una form apposita). Inoltre è possibile aggiungere nuove categorie tramite il pulsante inserisci nuove categorie (che porterà ad una pagina con una form apposita) e attribuire le categorie ai prodotti tramite il pulsante gestisci categorie sulla card dei prodotti. Verrà aperta la pagina in Figura 15, la quale permette di associare e dissociare le categorie ai prodotti (utili poi per il filtro di ricerca nelle pagine dei clienti).

<figure style="text-align: center;">
    <img src="imgs/16.png"  width="350">
    <figcaption>Figura 15</figcaption>
</figure>

### 5.2.3 Gestione dei clienti

<figure style="text-align: center;">
    <img src="imgs/17.png"  width="350">
    <figcaption>Figura 16</figcaption>
</figure>

Cliccando sul pulsante gestisci clienti della navbar viene aperta la pagina in Figura 16. Tramite questa pagina è possibile visualizzare tutti i clienti della tabella cliente. Per quelli che si sono registrati al sito è possibile visualizzare l'username, mentre per quelli che non si sono registrati al sito è possibile, tramite il pulsante crea account, creare un nome utente e una password per loro. Per gli utenti che hanno creato un account associato al sito è possibile anche disabilitarli (o abilitarli se sono stati disabilitati) all'accesso in quest'ultimo. Può essere utile in caso di richiesta esplicita da parte di un utente per esempio se gli sono state rubate le credenziali (quindi bloccare possibili acquisti da parte di terzi), oppure per altri motivi.

Per gli utenti che possiedono una tessera, sarà visibile il pulsante visualizza tessera che permette di visualizzare una modale con le informazioni sulla tessera, quali punti, negozio in cui è stata aperta e data di apertura. Per i clienti che non hanno ancora aperto una tessera, è possibile associargliela tramite il pulsante associa tessera, il quale porta ad una pagina con una form opportuna. Verrà scelto il negozio a cui associare la tessera e la data di rilascio.

Il pulsante mostra ordini permette di visualizzare tutti gli ordini di un dato cliente. Verrà visualizzata una schermata simile a quella in Figura 6, dalla quale è possibile selezionare un ordine e visualizzarne i dettagli, accedendo ad una schermata simile a quella in Figura 7.

Dalla pagina in Figura 16 è possible inserire nuovi clienti e visualizzare tutti i tesserati, indipendentemente dal negozio a cui la tessera è associata. Questo è possibile farlo attraverso i pulsanti prima dei filtri, rispettivamente inserisci nuovi clienti e visualizza tesserati. Oltre alla visualizzazione dei tesserati, dalla stessa pagina è possibile cliccare su due pulsanti, uno per visualizzare i clienti con una tessera con più di 300 punti e uno per visualizzare le tessere associate a negozi chiusi.

### 5.2.4 Fornitori e fatture

<figure style="text-align: center;">
    <img src="imgs/18.png"  width="350">
    <figcaption>Figura 17</figcaption>
</figure>

Cliccando sul pulsante fornitori e fatture della navbar viene visualizzata la pagina in Figura 17. Sono presenti delle card con le informazioni dei fornitori presenti nel database (attivi e non attivi) e sarà possibile visualizzare il magazzino e le fatture associate ad essi e a negozi della catena.

<figure style="text-align: center;">
    <img src="imgs/19.png"  width="350">
    <figcaption>Figura 18</figcaption>
</figure>



In Figura 18 è possibile visualizzare la tabella mostrata alla pressione del pulsante mostra magazzino, mentre in Figura 19 quella mostrata alla pressione del pulsante mostra fatture.

<figure style="text-align: center;">
    <img src="imgs/20.png"  width="350">
    <figcaption>Figura 19</figcaption>
</figure>

Tramite i pulsanti appositi in fondo alla navbar il manager può fare logout o accedere alla pagina di cambio password, la cui form è molto simile a quella già vista per i clienti.