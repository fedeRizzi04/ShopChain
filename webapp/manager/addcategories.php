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

<h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-personalizzata">
        <li class="breadcrumb-item">
        <a href="/manager/manageproducts.php">Gestisci prodotti</a>
        </li>
        
        <li class="breadcrumb-item active" aria-current="page">Inserisci categorie</li>
    </ol>
</nav>

<?php  

if(isset($_POST, $_POST['aggiungicat'])){

    
    $res = aggiungi_categoria(
        $_POST['codicecat'], 
        $_POST['nomecat'], 
    );

    if(empty($res)){
        ?>
        <div class="alert alert-success text-center mt-3" role="alert">
            <p>Categoria inserita correttamente</p>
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
        <h5 class="stile-header text-center">Inserisci le informazioni della nuova categoria</h3>
<?php
        include_once("../components/form_categories.php");
?>
    </div>
</div>

<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>