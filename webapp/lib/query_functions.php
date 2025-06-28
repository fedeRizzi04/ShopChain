<?php
ini_set ("display_errors", "On"); 
ini_set("error_reporting", E_ALL);
include_once('functions.php');




function select_prodotti($negozio, $nomeprod, $ordinamento){
    $conn = open_pg_connection();
    set_search_path($conn);

    $sql = "select i.prodotto, i.negozio, i.prezzo, i.pezzi, p.nome as nome_prod, p.descrizione, p.immagine, n.via_civico as via, n.citta
            from inventario i inner join negozio n on i.negozio = n.codice
            inner join prodotto p on i.prodotto = p.codice";

    $where = [];
    $params = [];
    $idparam = 1;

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

    
    if(!empty($ordinamento)){
        $sql .= " order by " . $ordinamento;
    }

    $result = pg_prepare($conn, "", $sql);
    $result = pg_execute($conn, "", $params);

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