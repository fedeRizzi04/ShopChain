<?php
// ini_set("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/functions.php");
check_login();
include_once("../lib/query_functions.php");

include_once("../components/head.php"); 


echo "<body>"; 

?>
<div class="container mt-3">

<h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-personalizzata">
        <li class="breadcrumb-item">
        <a href="/manager/manageproducts.php">Gestisci prodotti</a>
        </li>
        
        <li class="breadcrumb-item active" aria-current="page">Inserisci prodotti</li>
    </ol>
</nav>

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
            <p><?php echo htmlspecialchars($res); ?></p>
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