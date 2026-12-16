<?php
// ini_set ("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);
include_once('functions.php');




function select_prodotti($negozio, $nomeprod, $ordinamento, $categoria){
    $conn = open_pg_connection();
    set_search_path($conn);

    $where = [];
    $params = [];
    $idparam = 1;
    $where[] = "i.pezzi > 0"; 

    if(!empty($categoria)){
        $sql = "select i.prodotto, i.negozio, i.prezzo, i.pezzi, p.nome as nome_prod, p.descrizione, p.immagine, n.via_civico as via, n.citta
                from inventario i inner join negozio n on i.negozio = n.codice
                inner join prodotto p on p.codice = i.prodotto
                inner join classificazione c on c.prodotto = p.codice";

        $where[] = "c.categoria = $".$idparam;
        $params[] = $categoria;
        $idparam++;
    }else{

        $sql = "select i.prodotto, i.negozio, i.prezzo, i.pezzi, p.nome as nome_prod, p.descrizione, p.immagine, n.via_civico as via, n.citta
                from inventario i inner join negozio n on i.negozio = n.codice
                inner join prodotto p on i.prodotto = p.codice";
    }

    
    if(!empty($negozio)){
        $where[] = "n.codice = $".$idparam;
        $params[] = $negozio;
        $idparam++;
    }
    if(!empty($nomeprod)){
        $where[] = "p.nome ilike $".$idparam;
        $params[] = "%" . $nomeprod . "%";
        $idparam++;
    }

    if(count($where) > 0){
        $sql .= " where " . implode(" and ", $where);
    }

    
    // order by non può essere parametrizzato: si accettano solo i valori previsti dal form (evita SQL injection)
    $ordinamenti_ammessi = ["prezzo asc", "prezzo desc", "pezzi asc", "pezzi desc"];
    if(in_array($ordinamento, $ordinamenti_ammessi, true)){
        $sql .= " order by " . $ordinamento;
    }

    $result = pg_prepare($conn, "", $sql);
    $result = pg_execute($conn, "", $params);

    close_pg_connection($conn); 
    return $result;
}



function option_negozio($mostracodice){

    $conn = open_pg_connection();

    set_search_path($conn);

    $sql = "
        select codice, via_civico, citta
        from negozio
        where attivo = true
    ";

    $result = pg_prepare($conn, "sel", $sql); 
    $result = pg_execute($conn, "sel", []); 

    if($result){
        while($row = pg_fetch_assoc($result)){

            $stringa = '<option value="' . $row['codice'] . '">';
            if($mostracodice){
                $stringa = $stringa . $row['codice'] . " | ";
            }
            $stringa = $stringa . $row['via_civico'] . " - " . $row['citta'] . "</option>";
            echo $stringa;
        }
    }

    close_pg_connection($conn);

}

function option_categoria(){

    $conn = open_pg_connection();

    set_search_path($conn);

    $sql = "
        select *
        from categoria
    ";

    $result = pg_prepare($conn, "sel", $sql); 
    $result = pg_execute($conn, "sel", []); 

    if($result){
        while($row = pg_fetch_assoc($result)){
            echo '<option value="' . $row['codice'] . '">' . $row['nome'] . "</option>";
        }
    }

    close_pg_connection($conn);


}


function aggiungicarrello($cliente, $negozio, $prod, $qt){

    $ret = false;


    $conn = open_pg_connection();
    set_search_path($conn);
    
    $sql = "select * from aggiorna_inserisci_carrello($1, $2, $3, $4)"; 

    $result = pg_prepare($conn, "ins_car", $sql);
    $result = pg_execute($conn, "ins_car", array($cliente, $negozio, $prod, $qt)); 

    if(!$result){
        $ret = pg_last_error($conn);
    }

    close_pg_connection($conn); 

    return $ret;

}

function visualizzacarrello($cliente){
    
    $conn = open_pg_connection();
    set_search_path($conn);

    $sql = "
    select c.prodotto, c.negozio, p.nome as nomeprod, n.via_civico, n.citta, i.prezzo, c.pezzi, i.pezzi as disp
    from carrello c inner join inventario i on i.negozio = c.negozio and i.prodotto = c.prodotto
    inner join prodotto p on c.prodotto = p.codice
    inner join negozio n on c.negozio = n.codice
    where cliente = $1 
    order by c.prodotto, c.negozio
    "; 

    $params = array($cliente);

    $result = pg_prepare($conn, "sel_cmd", $sql);
    $result = pg_execute($conn, "sel_cmd", $params);

    close_pg_connection($conn);
    return $result;
}

function rimozione_elementi_carrello($cliente, $negozio, $prodotto){

    $conn = open_pg_connection();
    set_search_path($conn);

    $sql = "delete from carrello where cliente = $1 and negozio = $2 and prodotto = $3";
    $params = array($cliente, $negozio, $prodotto); 

    $result = pg_prepare($conn, "del_cmd", $sql);
    $result = pg_execute($conn, "del_cmd", $params);

    close_pg_connection($conn); 

    return $result;

}

function modifica_pezzi_carrello($pezzi, $cliente, $negozio, $prodotto){
    $conn = open_pg_connection();
    set_search_path($conn);

    $sql = "update carrello set pezzi = $1 where cliente = $2 and negozio = $3 and prodotto = $4";
    $params = array($pezzi, $cliente, $negozio, $prodotto); 

    $result = pg_prepare($conn, "upd_cmd", $sql);
    $result = pg_execute($conn, "upd_cmd", $params);

    close_pg_connection($conn); 

    return $result;

}


function piazza_ordine($cliente, $sconto, $data){

    $conn = open_pg_connection();
    set_search_path($conn);
    $ritorno = null;

    $data = empty($data) ? null : date('Y-m-d', strtotime($data));

    $sql = "select * from ordine_utente_carrello($1, $2, $3)";
    $params = array($cliente, $sconto, $data); 

    $result = @pg_prepare($conn, "sel_cmd", $sql);
    $result = @pg_execute($conn, "sel_cmd", $params);

    if(!$result){
        $err = pg_last_error($conn);
        $ritorno = strtok($err, "\n");
    }else{
        $ritorno = "";
    }

    close_pg_connection($conn);
    return $ritorno;

}

function punti_tessera_cliente($cliente){

    $punti = -1;

    $conn = open_pg_connection();
    set_search_path($conn);

    $sql = "select * from punti_tessera($1)";
    $params = array($cliente);
    
    $result = pg_prepare($conn, "sel_pnt", $sql);
    $result = pg_execute($conn, "sel_pnt", $params); 

    if($result && $row = pg_fetch_assoc($result)){
        $punti = $row['punti_tessera']; 
    }

    close_pg_connection($conn); 
    return $punti; 
}


function option_sconto($punti){

    if($punti >= 100){
        echo '<option value="5">Sconto del 5% (-100 punti)</option>';
    }
    
    if($punti >= 200){
        echo '<option value="15">Sconto del 15% (-200 punti)</option>';
    }

    if($punti >= 300){
        echo '<option value="30">Sconto del 30% (-300 punti)</option>';
    }

}

// $cliente = null --> nessun filtro sulla tabella ordine
function visualizza_ordini($cliente){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select codice, data_ordine, data_consegna, cliente
        from ordine
    ";
    $params = Array();

    if(!is_null($cliente)){
        $sql = $sql . " where cliente = $1";
        $params[] = $cliente;
    }

    $sql = $sql . " order by codice desc"; 


    $result = pg_prepare($conn, "sel_ord", $sql);
    $result = pg_execute($conn, "sel_ord", $params);

    close_pg_connection($conn);
    return $result;
}


function dettagli_ordine($nordine){

    $conn = open_pg_connection();
    set_search_path($conn); 

    //dettagli su prodotti, pezzi e prezzi

    $sql = "
        select p.nome, n.via_civico, n.citta, d.pezzi, round((prezzo_totale / pezzi) :: numeric, 2) as prezzo_unitario
        from dettaglio d inner join negozio n on d.negozio = n.codice 
        inner join prodotto p on d.prodotto = p.codice 
        where d.ordine = $1
        ";
    $params1 = array($nordine);

    $result1 = pg_prepare($conn, "sel_det", $sql);
    $result1 = pg_execute($conn, "sel_det", $params1);

    // altre info su ordine
    $sql2 = "
        select sconto, totale_scontato, o.via_civico, o.citta, nome, cognome
        from ordine o inner join cliente c on o.cliente = c.id 
        where o.codice = $1
    ";

    $params2 = array($nordine);

    $result2 = pg_prepare($conn, "sel_det2", $sql2);
    $result2 = pg_execute($conn, "sel_det2", $params2);


    close_pg_connection($conn);
    return array($result1, $result2);
}

function indirizzo_cliente($cliente){

    $conn = open_pg_connection();
    set_search_path($conn); 


    $sql = "
        select via_civico, citta
        from cliente
        where id = $1
    "; 
    $params = array($cliente); 

    $result = pg_prepare($conn, "sel_indirizzo", $sql); 
    $result = pg_execute($conn, "sel_indirizzo", $params);

    close_pg_connection($conn);
    return $result;
}

function modifica_indirizzo_cliente($cliente, $via_civico, $citta){

    $conn = open_pg_connection();
    set_search_path($conn); 


    $sql = "update cliente set via_civico = $1, citta = $2 where id = $3";
    $params = array($via_civico, $citta, $cliente); 

    $result = pg_prepare($conn, "upd_indirizzo", $sql);
    $result = pg_execute($conn, "upd_indirizzo", $params); 

    close_pg_connection($conn);
    return $result;
}

// restituisce la tessera (se esiste) di un cliente
function restituisci_tessera($cliente){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select t.punti, t.data_richiesta, n.via_civico, n.citta
        from tessera t inner join negozio n on t.negozio = n.codice
        where t.cliente = $1
    ";
    $params = array($cliente); 

    $result = pg_prepare($conn, "sel_tes", $sql);
    $result = pg_execute($conn, "sel_tes", $params); 

    close_pg_connection($conn);

    return $result;
}


// funzioni per manager


//restituisce i negozi attivi
function negozi($attivo){

    $attivo = $attivo ? 'true' : 'false';    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = " 
        select codice, via_civico, citta, responsabile, email
        from negozio
        where attivo = $1
    "; 
    $params = array($attivo);

    $result = pg_prepare($conn, "sel_negozi", $sql);
    $result = pg_execute($conn, "sel_negozi", $params);

    close_pg_connection($conn);
    return $result;
}


function info_negozio($negozio){
    $conn = open_pg_connection();
    set_search_path($conn); 


    $sql = "select via_civico, citta from negozio where codice = $1";
    $params = array($negozio);

    $result = pg_prepare($conn, "sel_negozio", $sql); 
    $result = pg_execute($conn, "sel_negozio", $params);
    
    close_pg_connection($conn);
    return $result;
}

// prodotti nell'inventario di un negozio:
function inventario_negozio($negozio){
    $conn = open_pg_connection();
    set_search_path($conn); 


    $sql = "
        select p.codice, p.nome, i.prezzo, i.pezzi, n.codice as negozio
        from inventario i inner join negozio n on i.negozio = n.codice
        inner join prodotto p on p.codice = i.prodotto
        where negozio = $1
        order by p.codice, p.nome
    ";
    $params = array($negozio);

    $result = pg_prepare($conn, "sel_inventario", $sql); 
    $result = pg_execute($conn, "sel_inventario", $params);
    
    close_pg_connection($conn);
    return $result;
}


// modifica il prezzo di un prodotto nell'inventario di un negozio
function modifica_prezzo_inventario($negozio, $prodotto, $prezzo){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "update inventario set prezzo = $1 where negozio = $2 and prodotto = $3";
    $params = array($prezzo, $negozio, $prodotto);  

    $result = pg_prepare($conn, "upd_prezzo", $sql);
    $result = pg_execute($conn, "upd_prezzo", $params);

    close_pg_connection($conn);
    return $result;
}


function info_prodotto_modale($codprodotto){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "select nome, immagine from prodotto where codice = $1"; 
    $params = array($codprodotto);

    $result = pg_prepare($conn, "sel_prod", $sql);
    $result = pg_execute($conn, "sel_prod", $params);

    close_pg_connection($conn);
    return $result;

}


//rifornimento di un prodotto da parte di un negozio
function rifornimento_prodotto($negozio, $prodotto, $pezzi){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "select * from ordine_negozio_prodotto_fornitore($1, $2, $3)";
    $params = array($negozio, $prodotto, $pezzi);

    $result = @pg_prepare($conn, "rif", $sql);
    $result = @pg_execute($conn, "rif", $params);

    if(!$result){
        $err = pg_last_error($conn);
        $ritorno = strtok($err, "\n");
    }else{
        $ritorno = "";
    }

    close_pg_connection($conn);
    return $ritorno;
}

// rimozione di un prodotto dall'inventario di un negozio
function rimuovi_prodotto_inventario($prodotto, $negozio){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "delete from inventario where prodotto = $1 and negozio = $2";
    $params = array($prodotto, $negozio);

    $result = pg_prepare($conn, "del_inv", $sql);
    $result = pg_execute($conn, "del_inv", $params);

    close_pg_connection($conn);
    return $result;

}

//funzione che restituisce i prodotti che un negozio non ha nell'inventario (con un eventuale filtro sul nome)
function select_prodotti_non_inventario($negozio, $nome){

    // se nome è vuoto allora non c'è il filtro sul nome
    $conn = open_pg_connection();
    set_search_path($conn); 
    $sql = "
        select p.*
        from prodotto p left join inventario i on p.codice = i.prodotto and i.negozio = $1
        where i.prodotto is null
    ";
    $params = [];
    $params[] = $negozio;

    if(!empty($nome)){
        $sql = $sql . " and p.nome ilike $2"; 
        $params[] = "%" . $nome . "%"; 
    }

    $result = pg_prepare($conn, "sel_prod", $sql);
    $result = pg_execute($conn, "sel_prod", $params);

    close_pg_connection($conn);
    return $result;
}

// aggiunge all'inventario di un negozio un prodotto
function aggiungi_prodotto_inventario($prodotto, $negozio, $prezzo, $qt){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        insert into inventario values($1, $2, $3, $4)
    ";
    $params = array($prodotto, $negozio, $prezzo, $qt);

    $result = pg_prepare($conn, "ins_inv", $sql);
    $result = pg_execute($conn, "ins_inv", $params);

    close_pg_connection($conn);
    return $result;
}

// inserimento di un prodotto
function inserisci_prodotto($codice, $nome, $descrizione, $immagine){


    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        insert into prodotto values($1, $2, $3, $4)
    ";
    $params = array($codice, $nome, $descrizione, $immagine);

    $result = pg_prepare($conn, "ins_prod", $sql);
    $result = @pg_execute($conn, "ins_prod", $params);

    if(!$result){
        $err = pg_last_error($conn);
        close_pg_connection($conn);
        return strtok($err, "\n");
    }

    close_pg_connection($conn);
    return "";
}

// seleziona tutti i prodotti
function select_tutti_prodotti($nome){

    $conn = open_pg_connection();
    set_search_path($conn); 
    $sql = "
        select *
        from prodotto
    ";

    $params = [];

    if(!empty($nome)){
        $sql = $sql . " where nome ilike $1";
        $params[] = "%" . $nome . "%";
    }

    $sql = $sql . " order by codice"; 

    $result = pg_prepare($conn, "sel_prod", $sql);
    $result = pg_execute($conn, "sel_prod", $params);

    close_pg_connection($conn);
    return $result;
}

// funzione di modifica prodotto
function modifica_prodotto($codicenew, $codiceold, $nome, $descrizione, $immagine){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        update prodotto set codice = $1, nome = $2, descrizione = $3, immagine = $4 where codice = $5
    ";

    $imm = empty($immagine) ? null : $immagine;
    $params = array($codicenew, $nome, $descrizione, $imm, $codiceold);
    $result = pg_prepare($conn, "upd_prod", $sql);
    $result = @pg_execute($conn, "upd_prod", $params);

    if(!$result){
        $err = pg_last_error($conn);
        close_pg_connection($conn);
        return strtok($err, "\n");
    }

    close_pg_connection($conn);
    return "";
}

//funzione di ricerca clienti, con tessera
function cliente_tessera($nome, $cognome){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select c.*, t.punti, t.data_richiesta, n.via_civico as via_negozio, n.citta as citta_negozio, u.username, u.disabilitato
        from cliente c left join tessera t on c.id = t.cliente left join negozio n on t.negozio = n.codice left join utente u on c.id = u.cliente
    ";

    $params = [];

    if(!empty($nome)){
        $sql = $sql . " where c.nome ilike $1";
        $params[] = "%" . $nome . "%";
    }

    if(!empty($cognome)){
        if(count($params) == 0){
            $sql = $sql . " where c.cognome ilike $1";
        }else{
            $sql = $sql . " and c.cognome ilike $2";
        }
        $params[] = "%" . $cognome . "%";
    }

    $sql = $sql . " order by c.cognome, c.nome"; 

    $result = pg_prepare($conn, "sel_cli", $sql);
    $result = pg_execute($conn, "sel_cli", $params);

    close_pg_connection($conn);
    return $result;
}


function abilita_disabilita_utente($username, $disabilitato){

    if($disabilitato){
        $disabilitato = "true";
    }else{
        $disabilitato = "false";
    }
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "update utente set disabilitato = $1 where username = $2";
    $params = array($disabilitato, $username);

    $result = pg_prepare($conn, "upd_utente", $sql);
    $result = pg_execute($conn, "upd_utente", $params);

    close_pg_connection($conn);
    return $result;

}   


// funzione per inserire un utente cliente
function inserisci_utente_cliente($username, $password, $idcliente){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "insert into utente (username, password, cliente) values($1, crypt($2, gen_salt('bf')), $3)";
    $params = array($username, $password, $idcliente);

    $result = pg_prepare($conn, "ins_utente", $sql);
    $result = @pg_execute($conn, "ins_utente", $params);

    if(!$result){
        $err = pg_last_error($conn);
        close_pg_connection($conn);
        return strtok($err, "\n");
    }

    close_pg_connection($conn);
    return "";
}

//dato un cliente e le informazioni sulla tessera, apre una tessera al cliente
function associa_tessera($cliente, $data, $negozio){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "insert into tessera values ($1, $2, 0, $3)";
    $params = array($cliente, $data, $negozio);

    $result = pg_prepare($conn, "ins_tes", $sql);
    $result = @pg_execute($conn, "ins_tes", $params);

    if(!$result){
        $err = pg_last_error($conn);
        close_pg_connection($conn);
        return strtok($err, "\n");
    }

    close_pg_connection($conn);
    return "";
}

//inserisce un cliente nel database
function inserisci_cliente($cf, $nome, $cognome, $via, $citta){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "insert into cliente (cf, nome, cognome, via_civico, citta) values ($1, $2, $3, $4, $5)";
    $params = array($cf, $nome, $cognome, $via, $citta);

    $result = pg_prepare($conn, "ins_cli", $sql);
    $result = @pg_execute($conn, "ins_cli", $params);

    if(!$result){
        $err = pg_last_error($conn);
        close_pg_connection($conn);
        return strtok($err, "\n");
    }

    close_pg_connection($conn);
    return "";
}

// elimina (soft) un negozio:
function elimina_negozio($codice){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "delete from negozio where codice = $1";
    $params = array($codice);

    $result = pg_prepare($conn, "del_negozio", $sql);
    //si attiva il trigger per la soft delete del negozio
    $result = @pg_execute($conn, "del_negozio", $params);

    if(!$result){
        $err = pg_last_error($conn);
        close_pg_connection($conn);
        return strtok($err, "\n");
    }
    close_pg_connection($conn); 
    return "";

}

// lista dei tesserati dato un negozio:
function tesserati_negozio($codicenegozio){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "select * from lista_tesserati_negozio($1)";
    $params = array($codicenegozio);

    $result = pg_prepare($conn, "sel_tess", $sql);
    $result = pg_execute($conn, "sel_tess", $params);

    close_pg_connection($conn);
    return $result;
}

// funzione per riaprire un negozio
function riapri_negozio($codice){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "update negozio set attivo = true where codice = $1";
    $params = array($codice);

    $result = pg_prepare($conn, "upd_negozio", $sql);
    $result = pg_execute($conn, "upd_negozio", $params);

    if(!$result){
        $err = pg_last_error($conn);
        close_pg_connection($conn);
        return strtok($err, "\n");
    }

    close_pg_connection($conn);
    return "";
}

// restituisce le tessere aperte, l'utente a cui è associata e il negozio in cui è stata aperta
function info_tessere(){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select c.cf, c.nome, c.cognome, c.via_civico as viacliente, u.username, c.citta as cittacliente, t.punti, t.data_richiesta, n.via_civico as vianegozio, n.citta as cittanegozio, attivo
        from tessera t inner join cliente c on t.cliente = c.id inner join negozio n on n.codice = t.negozio left join utente u on c.id = u.cliente
        order by c.cognome, c.nome
    ";

    $result = pg_prepare($conn, "sel_tessere", $sql);
    $result = pg_execute($conn, "sel_tessere", []);

    close_pg_connection($conn);
    return $result;

}

function info_tessere_negozi_chiusi(){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select c.cf, c.nome, c.cognome, c.via_civico, c.citta, t.punti, t.data_richiesta, n.via_civico as vianegozio, n.citta as cittanegozio, attivo, u.username
        from tessere_negozi_chiusi t inner join cliente c on t.cliente = c.id inner join negozio n on n.codice = t.negozio left join utente u on c.id = u.cliente
        order by c.cognome, c.nome
    ";

    $result = pg_prepare($conn, "sel_tessere_chiuse", $sql);
    $result = pg_execute($conn, "sel_tessere_chiuse", []);

    close_pg_connection($conn);
    return $result;

}

function info_tessere_300punti(){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select cs3.*, u.username 
        from clienti_sopra_300_punti cs3 left join utente u on cs3.id = u.cliente 
        order by cs3.cognome, cs3.nome
    ";

    $result = pg_prepare($conn, "sel_tessere_300punti", $sql);
    $result = pg_execute($conn, "sel_tessere_300punti", []);

    close_pg_connection($conn);
    return $result;

}

// funzione che restituisce i fornitori
function fornitori(){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select *
        from fornitore 
        order by nome, citta 
    ";

    $result = pg_prepare($conn, "sel_fornitori", $sql);
    $result = pg_execute($conn, "sel_fornitori", []);

    close_pg_connection($conn);
    return $result;
}

// dato un fornitore, restituisce i prodotti nel magazzino
function prodotti_fornitore($fornitore){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select p.codice, p.nome, m.prezzo, m.pezzi
        from magazzino m inner join prodotto p on m.prodotto = p.codice
        where m.fornitore = $1
        order by p.codice, p.nome
    ";
    $params = array($fornitore);

    $result = pg_prepare($conn, "sel_prod_forn", $sql);
    $result = pg_execute($conn, "sel_prod_forn", $params);

    close_pg_connection($conn);
    return $result;
}

// dato un fornitore, restituisce le fatture a lui associate
function fatture_fornitore($fornitore){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select dataora, data_consegna, n.codice as codnegozio, n.via_civico as vianegozio, n.citta as cittanegozio, fo.nome as nomefornitore,
        p.codice as codprodotto, p.nome, f.pezzi, f.totale, f.numero
        from ordini_fornitore($1) f inner join negozio n on f.negozio = n.codice inner join fornitore fo on f.fornitore = fo.piva
        inner join prodotto p on f.prodotto = p.codice
    "; 
    $params = array($fornitore);

    $result = pg_prepare($conn, "sel_fatture_forn", $sql);
    $result = pg_execute($conn, "sel_fatture_forn", $params);

    close_pg_connection($conn);
    return $result;
}


// dato un negozio, restituisce le fatture associate (acquisti presso fornitori)
function fatture_negozio($negozio){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select dataora, data_consegna, n.codice as codnegozio, n.via_civico as vianegozio, n.citta as cittanegozio, fo.nome as nomefornitore,
        p.codice as codprodotto, p.nome, f.pezzi, f.totale, f.numero
        from fattura f inner join negozio n on f.negozio = n.codice inner join prodotto p on f.prodotto = p.codice inner join fornitore fo on f.fornitore = fo.piva
        where n.codice = $1
        order by dataora desc
    "; 
    $params = array($negozio);

    $result = pg_prepare($conn, "sel_fatture_neg", $sql);
    $result = pg_execute($conn, "sel_fatture_neg", $params);

    close_pg_connection($conn);
    return $result;
}

// funzione per aggiungere un negozio
function aggiungi_negozio($codice, $via_civico, $citta, $attivo, $responsabile, $email){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        insert into negozio (codice, via_civico, citta, attivo, responsabile, email) 
        values ($1, $2, $3, $4, $5, $6)
    ";
    $attivo = $attivo == "1" ? true : false;
    $params = array($codice, $via_civico, $citta, $attivo, $responsabile, $email);

    $result = pg_prepare($conn, "ins_negozio", $sql);
    $result = @pg_execute($conn, "ins_negozio", $params);

    if(!$result){
        $err = pg_last_error($conn);
        close_pg_connection($conn);
        return strtok($err, "\n");
    }

    close_pg_connection($conn);
    return "";
}


// inserisce una nuova cateogoria:
function aggiungi_categoria($codice, $nome){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        insert into categoria (codice, nome) 
        values ($1, $2)
    ";
    $params = array($codice, $nome);

    $result = pg_prepare($conn, "ins_cat", $sql);
    $result = @pg_execute($conn, "ins_cat", $params);

    if(!$result){
        $err = pg_last_error($conn);
        close_pg_connection($conn);
        return strtok($err, "\n");
    }

    close_pg_connection($conn);
    return "";
}


// restituisce le categorie associate ad un prodotto
function categorie_prodotto($codprodotto){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        select c.codice, c.nome
        from classificazione cl inner join categoria c on cl.categoria = c.codice
        where cl.prodotto = $1
        order by c.nome
    ";
    $params = array($codprodotto);

    $result = pg_prepare($conn, "sel_cat_prod", $sql);
    $result = pg_execute($conn, "sel_cat_prod", $params);

    close_pg_connection($conn);
    return $result;
}

// restituisce le categorie non associate ad un prodotto
function categorie_non_associate_prodotto($codprodotto){
    $conn = open_pg_connection();
    set_search_path($conn);

    $sql = "
        select c.codice, c.nome
        from categoria c left join classificazione cl on c.codice = cl.categoria and cl.prodotto = $1
        where cl.categoria is null
        order by c.nome
    ";
    $params = array($codprodotto);
    $result = pg_prepare($conn, "sel_cat_non_prod", $sql);
    $result = pg_execute($conn, "sel_cat_non_prod", $params);

    close_pg_connection($conn);
    return $result;
}


// rimuove una categoria da un prodotto
function rimuovi_categoria_prodotto($codprodotto, $codcategoria){
    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
        delete from classificazione where prodotto = $1 and categoria = $2
    ";
    $params = array($codprodotto, $codcategoria);

    $result = pg_prepare($conn, "del_cat_prod", $sql);
    $result = pg_execute($conn, "del_cat_prod", $params);

    close_pg_connection($conn);
    return $result;
}

// associa una categoria ad un prodotto
function associa_categoria_prodotto($codprodotto, $codcategoria){
    $conn = open_pg_connection();
    set_search_path($conn);

    $sql = "
        insert into classificazione (prodotto, categoria) values ($1, $2)
    ";
    $params = array($codprodotto, $codcategoria);

    $result = pg_prepare($conn, "ins_cat_prod", $sql);
    $result = @pg_execute($conn, "ins_cat_prod", $params);

    if(!$result){
        $err = pg_last_error($conn);
        close_pg_connection($conn);
        return strtok($err, "\n");
    }

    close_pg_connection($conn);
    return "";
}



// query che restituisce i prossimi 6 giorni (a partire da 2 giorni dopo), per far scegliere la consegna al cliente
function prossimi_giorni_consegna(){

    $conn = open_pg_connection();
    set_search_path($conn); 

    $sql = "
    with recursive giorni (giorno, distanza) as (
	
        select now() :: date + 2, 0
        union
        select giorno + 1, distanza + 1
        from  giorni
        where distanza < 5
    )
    select giorno from giorni; 
    ";

    $result = pg_prepare($conn, "sel_giorni", $sql);
    $result = pg_execute($conn, "sel_giorni", []);

    close_pg_connection($conn);
    return $result;
}

// dato un cliente, cancella il suo carrello
function cancella_carrello($cliente){

    $conn = open_pg_connection();
    set_search_path($conn);

    $sql = "delete from carrello where cliente = $1";
    $params = array($cliente);

    $result = pg_prepare($conn, "del_car", $sql);
    $result = pg_execute($conn, "del_car", $params);

    close_pg_connection($conn); 

    return $result;


}

?>