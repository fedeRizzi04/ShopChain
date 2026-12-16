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
        
        <li class="breadcrumb-item active" aria-current="page">Categorie e prodotti</li>
    </ol>
</nav>

<?php  

if(isset($_POST, $_POST['rimuovi_cat'])){
    $res = rimuovi_categoria_prodotto($_POST['idprod'], $_POST['idcat']);
    
    if($res){
        ?>
        <div class="alert alert-success text-center mt-3" role="alert">
            <p>Categoria rimossa correttamente dal prodotto</p>
        </div>
        <?php
    }else{
        ?>
        <div class="alert alert-danger text-center mt-3" role="alert">
            <p>Errore nella rimozione della cateogoria, riprovare</p>
        </div>
        <?php
    } 
}


if(isset($_POST, $_POST['aggiungi_cat'])){
    $res = associa_categoria_prodotto($_POST['idprod'], $_POST['idcat']);
    
    if(empty($res)){
        ?>
        <div class="alert alert-success text-center mt-3" role="alert">
            <p>Categoria associata correttamente al prodotto</p>
        </div>
        <?php
    }else{
        ?>
        <div class="alert alert-danger text-center mt-3" role="alert">
            <p><?php echo htmlspecialchars($res); ?></p>
        </div>
        <?php
    } 
}


if(isset($_POST, $_POST['idprod'], $_POST['nomeprod'], $_POST['imm'])){
    $codprodotto = $_POST['idprod'];
    $nomeprodotto = $_POST['nomeprod'];
    $immagine = empty($_POST['imm']) ? "/images/placeholder_prodnondisp.png" : $_POST['imm'];
?>
<div class="mt-5">
    <h3 class="stile-header text-center">Gestione categorie per il prodotto: <?php echo htmlspecialchars($nomeprodotto); ?></h3>
    <img src="<?php echo htmlspecialchars($immagine); ?>" alt="Immagine del prodotto" class="img-fluid mx-auto d-block mb-3" style="max-width: 300px;">
</div>
<?php
    $res = categorie_prodotto($codprodotto);

    if(pg_num_rows($res) == 0){
        ?>
        <div class="alert alert-warning text-center" role="alert">
            <p>Nessuna categoria associata al prodotto selezionato</p>
        </div>
        <?php
    }else{
        ?>
        <div class="row justify-content-center">
            <div class="col-12 text-center mb-3">
                <h5>Categorie attualmente associate al prodotto:</h5>
            </div>
            <div class="col-md-8">
            <ul class="list-group">
            <?php while($record = pg_fetch_assoc($res)){ ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                <?php echo htmlspecialchars($record['nome']); ?>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" class="mb-0">
                    <input type="hidden" name="idprod" value="<?php echo htmlspecialchars($codprodotto); ?>">
                    <input type="hidden" name="idcat" value="<?php echo htmlspecialchars($record['codice']); ?>">
                    <input type="hidden" name="imm" value="<?php echo htmlspecialchars($immagine); ?>">
                    <input type="hidden" name="nomeprod" value="<?php echo htmlspecialchars($nomeprodotto); ?>">

                    <button type="submit" name="rimuovi_cat" class="btn btn-danger btn-sm" title="Rimuovi categoria">
                    &times;
                    </button>
                </form>
                </li>
            <?php } ?>

            </ul>
            </div>
        </div>
    <?php
    } 


    $res = categorie_non_associate_prodotto($codprodotto);

    if(pg_num_rows($res) == 0){
        ?>
        <div class="alert alert-warning text-center" role="alert">
            <p>Il prodotto è associato a tutte le categorie disponibili</p>
        </div>
        <?php
    }else{
        ?>
        <div class="row justify-content-center mt-4">
            <div class="col-12 text-center mb-3">
                <h5>Categorie disponibili da associare al prodotto:</h5>
            </div>
            <div class="col-md-8">
            <ul class="list-group">
            <?php while($record = pg_fetch_assoc($res)){ ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                <?php echo htmlspecialchars($record['nome']); ?>
                <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" class="mb-0">
                    <input type="hidden" name="idprod" value="<?php echo htmlspecialchars($codprodotto); ?>">
                    <input type="hidden" name="idcat" value="<?php echo htmlspecialchars($record['codice']); ?>">
                    <input type="hidden" name="imm" value="<?php echo htmlspecialchars($immagine); ?>">
                    <input type="hidden" name="nomeprod" value="<?php echo htmlspecialchars($nomeprodotto); ?>">

                    <button type="submit" name="aggiungi_cat" class="btn btn-success btn-sm" title="Aggiungi categoria">
                    +
                    </button>
                </form>
                </li>
            <?php } ?>
            </ul>
            </div>
        </div>
        <?php
    }
}

?>

</div>


<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>