<?php
include_once('conn_params.php');


function open_pg_connection(){
    $connection = "host=" .myhost . " dbname=" . mydb . " user=".myuser . " password=" .mypsw;
    return pg_connect($connection);
}

function close_pg_connection($conn){
    return pg_close($conn); 
}

function set_search_path($conn) {
    pg_prepare($conn, "set", "set search_path to progettonegozi");
    pg_execute($conn, "set", []);
}

function login($user, $pw) {

    $usr = null;
    $role = null;
    $disabled_message = '';


    $conn = open_pg_connection();

    set_search_path($conn);

    $sql = "select * from login($1, $2)"; 
    $params = array($user, $pw); 


    $result = pg_prepare($conn, "login_usr", $sql);
    $result = pg_execute($conn, "login_usr", $params); 

    if($row = pg_fetch_assoc($result)){
        
        if(!is_null($row['id'])){
            echo "dentro";
            echo $row['disabilitato']; 
            if($row['disabilitato'] === 'f' || !$row['disabilitato']){
                echo "dentro12"; 
                $usr = $row['username'];
                $role = ($row['cliente'] === null) ? "manager" : "cliente"; 
            }else{
                $disabled_message = "L'utente è stato disabilitato";
            }
        }
    }

    echo $usr;
    echo $role; 

    return array($usr, $role, $disabled_message); 
}

function redirect($path){
    header("Location: " . $path); 
    exit;
}



?>