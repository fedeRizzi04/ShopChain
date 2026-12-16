<?php
// ini_set("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/query_functions.php");
check_login();

include_once("../components/head.php"); 


echo "<body>"; 

?>
<div class="container mt-3">

<?php
include_once("../components/navbar_manager.php");
?>

<?php  

if(isset($_POST, $_POST['inserisci_negozio'])){

    
    $res = aggiungi_negozio(
        $_POST['codice'], 
        $_POST['via_civico'], 
        $_POST['citta'], 
        $_POST['attivo'], 
        $_POST['responsabile'], 
        $_POST['email']
    );

    if(empty($res)){
        ?>
        <div class="alert alert-success text-center mt-3" role="alert">
            <p>Negozio inserito correttamente</p>
        </div>
        <?php
    }else{
        ?>
        <div class="alert alert-danger text-center mt-3" role="alert">
            <p><?php echo htmlspecialchars($res); ?></p>
        </div>
        <?php
    } 
}?>
    <div class="mt-5">
        <h5 class="stile-header text-center">Inserisci le informazioni del nuovo negozio</h3>
<?php
        include_once("../components/form_addshop.php");
?>
    </div>
</div>

<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>