<?php
ini_set ("display_errors", "On"); 
ini_set("error_reporting", E_ALL);
include_once('functions.php');


function select_prodotti($negozio, $nomeprod, $ordinamento){

    $conn = open_pg_connection();

    set_search_path($conn);

    $sql = " i.prodotto, i.negozio, i.prezzo, i.pezzi, p.nome as nome_prod, p.descrizione, p.immagine, n.via_civico as via, n.citta
        select i.prezzo, i.pezzi 
        from inventario i inner join negozio n on i.negozio = n.codice
        inner join prodotto p on i.prodotto = p.codice
    ";
    $params = [];

    if(!is_null($negozio)){
        $sql = $sql . " where n.codice = $1 ";
        $params[] = $negozio;
    }
    if(!is_null($nomeprod)){
        $sql = $sql . "and p.nome ilike '%$2%' "; 
        $params[] = $nomeprod;
    }
    if(!is_null($ordinamento)){
        $sql = $sql . "order by $3 "; 
        $params[] = $ordinamento;
    }

    $result = pg_prepare($conn, "sel_prod", $sql);
    $result = pg_execute($conn, "sel_prod", $params); 

    close_pg_connection($conn); 
    return $result;
}


function option_negozio(){

    $conn = open_pg_connection();

    set_search_path($conn);

    $sql = "
        select codice, via_civico, citta
        from negozio
    ";

    $result = pg_prepare($conn, "sel", $sql); 
    $result = pg_execute($conn, "sel", []); 

    if($result){
        while($row = pg_fetch_assoc($result)){
            echo '<option value="' . $row['codice'] . '">' . $row['via_civico'] . " - " . $row['citta'] . "</option>";
        }
    }

    close_pg_connection($conn);

}

?>