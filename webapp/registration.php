<?php
ini_set ("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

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

if(!empty($error_msg)){
?>
<div class="alert alert-danger" role="alert">
    <p><?php echo $error_msg; ?></p>
</div>
<?php 
}

if(!empty($success_msg)){
?>
<div class="alert alert-success" role="alert">
    <p><?php echo $success_msg; ?></p>
</div>
<?php 
}
?>
<div class="container mt-5 border p-4 rounded">

<?php
include_once('components/form_customer.php');


include_once('components/script_bstrp.php');
?>
    <div class="mt-3">
        <span>Hai già un account?</span>
        <a href="index.php" class="btn btn-outline-secondary ms-2">Accedi</a>
    </div>
</div>
</body>
