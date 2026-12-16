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
    pg_prepare($conn, "set_path", "set search_path to progettonegozi");
    pg_execute($conn, "set_path", []);
}

function login($user, $pw) {

    $usr = null;
    $role = null;
    $disabled_message = '';
    $custid = null;


    $conn = open_pg_connection();

    set_search_path($conn);

    $sql = "select * from login($1, $2)"; 
    $params = array($user, $pw); 


    $result = pg_prepare($conn, "login_usr", $sql);
    $result = pg_execute($conn, "login_usr", $params); 

    if($row = pg_fetch_assoc($result)){
        if(!is_null($row['id'])){

            if($row['disabilitato'] == 'f'){
                $usr = $row['username'];
                $role = ($row['cliente'] === null) ? "manager" : "customer"; 
                $custid = $row['cliente']; 
            }else{
                $usr = "";
                $role = "";
                $disabled_message = "L'utente è stato disabilitato";
            }
        }
    }


    close_pg_connection($conn); 

    return array($usr, $role, $disabled_message, $custid); 
}

function redirect($path){
    header("Location: " . $path); 
    exit;
}


function insert_customer($cf, $nome, $cognome, $via, $citta, $usr, $psw){
    $conn = open_pg_connection();
    set_search_path($conn);

    $insert_cliente = "
        insert into cliente (cf, nome, cognome, via_civico, citta)
        values ($1, $2, $3, $4, $5)
        returning id
    ";

    $params_cliente = array($cf, $nome, $cognome, $via, $citta);

    $res_cliente = pg_prepare($conn, "insert_cliente", $insert_cliente);
    $res_cliente = pg_execute($conn, "insert_cliente", $params_cliente);

    if ($res_cliente && $row = pg_fetch_assoc($res_cliente)) {
        $cliente_id = $row['id'];

        $insert_utente = "
            insert into utente (username, password, cliente)
            values ($1, crypt($2, gen_salt('bf')), $3)
        ";
        $params_utente = array($usr, $psw, $cliente_id);

        $res_utente = pg_prepare($conn, "insert_utente", $insert_utente);
        $res_utente = pg_execute($conn, "insert_utente", $params_utente);

        if ($res_utente) {
            return '';
        } else {
            return "Errore inserimento utente: " . pg_last_error($conn);
        }
    } else {
        return "Errore inserimento cliente: " . pg_last_error($conn);
    }

    return '';
}

function check_login(){

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if(!isset($_SESSION['user']) || !isset($_SESSION['role']) || basename(dirname($_SERVER['SCRIPT_NAME'])) !== $_SESSION['role']){
        redirect("/index.php");
    }
}

function fetch_query($res){

    $app = Array();

    if($res){
        while($row = pg_fetch_assoc($res)){
            $app[] = $row;
        }
    }

    return $app;

}

function cambia_password($user, $pass){

    $conn = open_pg_connection();
    set_search_path($conn);


    $sql = "update utente set password = crypt($1, gen_salt('bf')) where username = $2";
    $params = array($pass, $user);

    $result = pg_prepare($conn, "upd_psw", $sql);
    $result = pg_execute($conn, "upd_psw", $params);

    close_pg_connection($conn);
    return $result;
}



?>