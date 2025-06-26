<?php
include_once('conn_params.php');


function open_pg_connection(){
    $connection = "host=" .myhost . "dbname=" . mydb . "user=".myuser . "password=" .mypsw;
    return pg_connect($connection);
}

function close_pg_connection($conn){
    return pg_close($conn); 
}

function set_search_path($schema, $conn) {
    pg_prepare($conn, "set", "set search_path to " . $schema);
    pg_execute($db, "set", []);
}

function login($user, $pw) {

    $usr = null;
    $role = null;
    $disabled_message = '';


    $conn = open_pg_connection();

    $sql = "select * from utente where username = $1 and password = crypt($2, password)"; 
    $params = array($user, $pw); 

    $result = pg_prepare($conn, "login_usr", $sql);
    $result = pg_execute($conn, "login_usr", $params); 

    if($row = pg_fetch_assoc($result)){
        if(!$row['disabilitato']){
            $usr = $row['username'];
            $role = ($row['cliente'] === null) ? "manager" : "cliente"; 
        }else{
            $disabled_message = "L'utente è stato disabilitato";
        }
    }

    return array($usr, $role, $disabled_message); 
}



?>