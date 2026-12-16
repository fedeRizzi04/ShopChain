<?php
// ini_set ("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$error_msg = ''; 
$success_msg = ''; 

require_once('lib/query_functions.php');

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
    $_POST['psw'], 
    $_POST['reg_cust']
)){

    $reg = insert_customer($_POST['cf'], $_POST['nome'], $_POST['cognome'], $_POST['via'], $_POST['citta'], $_POST['usr'], $_POST['psw']);
    if(empty($reg)){
        $success_msg = "Registrazione effettuata con successo, esegui il login <a href=\"index.php\">cliccando qui</a>";
    }else{
        $error_msg = "Errore nel processo di registrazione: " . $reg; 
    }
}

if(isset($_POST, $_POST['reg_cust_man'])){
    $reg = "";
    if(!empty($_POST['usr']) && !empty($_POST['psw'])){
        $reg = insert_customer($_POST['cf'], $_POST['nome'], $_POST['cognome'], $_POST['via'], $_POST['citta'], $_POST['usr'], $_POST['psw']);
    }else{
        $reg = inserisci_cliente($_POST['cf'], $_POST['nome'], $_POST['cognome'], $_POST['via'], $_POST['citta']);
    }

    if(empty($reg)){
        $success_msg = "Registrazione effettuata con successo";
    }else{
        $error_msg = "Errore nel processo di registrazione: " . $reg; 
    }
}


if(!empty($error_msg)){
?>
<div class="alert alert-danger text-center" role="alert">
    <p><?php echo htmlspecialchars($error_msg); ?></p>
</div>
<?php 
}
?>


<div class="container mt-5">

<?php
if(isset($_SESSION['user']) && isset($_SESSION['role'])){

    if($_SESSION['role'] == "customer"){
        redirect($_SESSION['role'] . "/home.php");  
    }else{?>
    <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-personalizzata">
            <li class="breadcrumb-item">
            <a href="/manager/managecustomers.php">Gestisci clienti</a>
            <li class="breadcrumb-item active" aria-current="page">Inserimento clienti</li>
        </ol>
    <?php
    }
      
}

if(!empty($success_msg)){
?>
<div class="alert alert-success text-center" role="alert">
    <p><?php echo $success_msg; ?></p>
</div>
<?php 
}
?>
<div class="container mt-5">
  <div class="border rounded p-4 shadow-sm mx-auto contenitore-form-ricerca">
<?php
if(!isset($_SESSION['user']) && !isset($_SESSION['role'])){
    include_once('components/form_reg_customer.php'); ?>
    <div class="mt-3 container">
        <span>Hai già un account?</span>
        <a href="index.php" class="btn btn-info ms-2">Accedi</a>
    </div>
<?php
}else if(isset($_SESSION['role']) && $_SESSION['role'] == "manager"){
    include_once('components/form_reg_cust_manager.php');
}  
?>
    </div>
</div>

<?php
include_once('components/script_bstrp.php');
?>

</div>
</body>
