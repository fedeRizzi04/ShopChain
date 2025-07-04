<?php
ini_set("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/functions.php");
check_login();
include_once("../lib/query_functions.php");

include_once("../components/head.php"); 


echo "<body>"; 

include_once("../components/navbar_manager.php");
?>
<div class="container mt-3">

<?php  

if(isset($_POST, $_POST['inserisci_prodotto'])){

    $immagine = empty($_POST['immagine']) ? null : $_POST['immagine'];
    $res = inserisci_prodotto($_POST['codice'], $_POST['nome'], $_POST['descrizione'], $immagine);

    if(empty($res)){
        ?>
        <div class="alert alert-success text-center" role="alert">
            <p>Prodotto inserito correttamente</p>
        </div>
        <?php
    }else{
        ?>
        <div class="alert alert-danger text-center" role="alert">
            <p><?php echo $res; ?></p>
        </div>
        <?php
    } 
}

include_once("../components/form_insertproduct.php");
?>

</div>


<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>