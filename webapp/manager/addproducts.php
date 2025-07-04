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

$nomeprod = isset($_SESSION['nomeprod_filtri']) ? $_SESSION['nomeprod_filtri'] : "";


echo "<body>"; 

if(isset($_POST, $_POST['filtri_man_prod'])){
    if(isset($_SESSION['filtri_manager_addpr'])){
        $_SESSION['filtri_manager_addpr'] = !$_SESSION['filtri_manager_addpr'];
    }else{
        $_SESSION['filtri_manager_addpr'] = false;
    }
}


if(isset($_POST, $_POST['prodname']) ){
    $nomeprod = $_POST['prodname'];
}

$_SESSION['nomeprod_filtri'] = $nomeprod;

?>

<div class="container mt-5"> 
  <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo $_SESSION['user']?></h1>

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-personalizzata">
        <li class="breadcrumb-item">
        <a href="/manager/home.php">Gestisci negozi</a>
        </li>
        <li class="breadcrumb-item">
        <form action="/manager/viewproducts.php" method="POST" style="display:inline;">
            <input type="hidden" name="codnegozio" value="<?php echo $_SESSION['negozio_inventario']; ?>">
            <button type="submit" class="btn btn-link p-0 m-0 align-baseline fs-6" style="text-decoration:underline; color:#0d6efd;">
            Inventario
            </button>
        </form>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Aggiungi prodotti</li>
    </ol>
</nav>


<div class="mt-4 contenitore-form-ricerca"> 

    <div class="d-flex justify-content-end mb-2">
        <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
            <button type="submit" name="filtri_man_prod" class="btn btn-primary">
                <i class="bi bi-filter"></i>
            </button>
        </form>
    </div>
    
    <?php
    if(!isset($_SESSION['filtri_manager_addpr']) || $_SESSION['filtri_manager_addpr']){
        include_once("../components/form_manager_sp.php");
    }
    ?>
</div>














</div>

<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>