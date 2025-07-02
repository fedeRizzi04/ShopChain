<?php
ini_set ("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

session_start(); 
$error_msg = ''; 
$success_msg = ''; 

require_once('lib/functions.php');

include_once('components/head.php'); 

?>
<body>
    

<?php
if(isset($_POST) && isset(
    $_POST['cf'],
    $_POST['nome'],
    $_POST['cognome'],
    $_POST['via'],
    $_POST['citta'],
    $_POST['usr'],
    $_POST['psw']
)){

    $reg = insert_customer($_POST['cf'], $_POST['nome'], $_POST['cognome'], $_POST['via'], $_POST['citta'], $_POST['usr'], $_POST['psw']);
    if(empty($reg)){
        $success_msg = "Registrazione effettuata con successo, esegui il login <a href=\"index.php\">cliccando qui</a>";
    }else{
        $error_msg = "Errore nel processo di registrazione: " . $reg; 
    }
}

if(isset($_SESSION['user']) && isset($_SESSION['role'])){
    redirect($_SESSION['role'] . "/home.php");    
}

if(!empty($error_msg)){
?>
<div class="alert alert-danger text-center" role="alert">
    <p><?php echo $error_msg; ?></p>
</div>
<?php 
}

if(!empty($success_msg)){
?>
<div class="alert alert-success text-center" role="alert">
    <p><?php echo $success_msg; ?></p>
</div>
<?php 
}
?>


<div class="container border rounded mt-5">

<?php
include_once('components/form_customer.php');


include_once('components/script_bstrp.php');
?>
    <div class="mt-3 container">
        <span>Hai già un account?</span>
        <a href="index.php" class="btn btn-outline-secondary ms-2">Accedi</a>
    </div>
</div>
</body>
