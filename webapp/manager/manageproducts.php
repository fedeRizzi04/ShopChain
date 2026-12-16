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

$nomeprod = isset($_SESSION['nomeprod_filtri_gestisci']) ? $_SESSION['nomeprod_filtri_gestisci'] : "";


$mostramodale = false;
$modelem = [];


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

$_SESSION['nomeprod_filtri_gestisci'] = $nomeprod;



if(isset($_POST, $_POST['mostra_modale'])){


    $modelem = [
        'codice'    => $_POST['idprod'],
        'nome' => $_POST['nomeprod'],
        'descrizione'  => $_POST['desc'],
        'immagine' => is_null($_POST['imm']) ? "" : $_POST['imm'],    
    ];

    $mostramodale = true;
    unset($_POST['mostra_modale']); 

}

?>

<div class="container mt-5"> 
   <?php include_once("../components/navbar_manager.php");?>

<?php
if(isset($_POST, $_POST['modifica_prod'])){

    


    $res = modifica_prodotto($_POST['codice_mod'], $_POST['idprod'], $_POST['nome_prod_mod'], $_POST['desc_mod'], $_POST['imm_mod']);
    if(empty($res)){
        ?>
        <div class="alert alert-success text-center mt-3" role="alert">
            <p>Prodotto modificato correttamente</p>
        </div>
        <?php
    }else{
        ?>
        <div class="alert alert-danger text-center mt-3" role="alert">
            <p>Errore durante la modifica del prodotto: <?php echo htmlspecialchars($res); ?></p>
        </div>
        <?php
    }
    unset($_POST['modifica_prod']);
}
?>

<div class="mt-4 contenitore-form-ricerca"> 

    <div class="d-flex justify-content-between mb-2">
        <div class="d-flex">
            <a href="/manager/insertproducts.php" class="btn btn-success">
                <i class="bi bi-plus-square-fill"></i> Inserisci nuovi prodotti
            </a>
            
            <a href="/manager/addcategories.php" class="btn btn-info ms-2">
                <i class="bi bi-plus-square-fill"></i> Inserisci nuove categorie
            </a>

        </div>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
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



<?php
$res = select_tutti_prodotti($nomeprod);
if(pg_num_rows($res) == 0){ ?>
    <div class="alert alert-warning text-center" role="alert">
      <p>Non sono presenti prodotti che il negozio non ha nel magazzino (anche in quantità nulla) con i seguenti filtri di ricerca sul nome: "<?php echo htmlspecialchars($nomeprod);?>"</p>
    </div>
<?php
}else{
    $prodotti = fetch_query($res); 
    echo '<div class="container mt-5">
            <div class="row gx-4 gy-5">';
    foreach($prodotti as $record){ ?>
        <div class="col-sm-6 col-md-6 col-lg-4 d-flex">
            <div class="card h-100 scheda-prodotto">
                
                <div class="scheda-immagine-wrapper">
                    <?php if(!is_null($record['immagine'])){ ?>
                        <img src="<?php echo htmlspecialchars($record['immagine'] ?? ''); ?>" alt="Immagine <?php echo htmlspecialchars($record['nome']); ?>">
                    <?php } else { ?>
                        <img src="../images/placeholder_prodnondisp.png" alt="Immagine non disponibile">
                    <?php } ?>
                </div>

                <div class="card-body p-3 d-flex flex-column">
                    <h5 class="scheda-titolo"><?php echo htmlspecialchars($record['nome']); ?></h5>
                    <p class="scheda-descrizione"><?php echo htmlspecialchars($record['descrizione']); ?></p>
                    
                    <div class="scheda-pulsante-wrapper d-grid gap-2">
                        <form method="POST" action="<?php $_SERVER['PHP_SELF'];?>">
                            <input type="hidden" name="idprod" value="<?php echo htmlspecialchars($record['codice']); ?>">
                            <input type="hidden" name="nomeprod" value="<?php echo htmlspecialchars($record['nome']); ?>">
                            <input type="hidden" name="desc" value="<?php echo htmlspecialchars($record['descrizione']); ?>">
                            <input type="hidden" name="imm" value="<?php echo htmlspecialchars($record['immagine'] ?? ''); ?>">
                            <button type="submit" name="mostra_modale" class="btn">Modifica prodotto</button>
                        </form>

                        <form method="POST" action="/manager/productscategories.php" class="mb-0">
                            <input type="hidden" name="idprod" value="<?php echo htmlspecialchars($record['codice']); ?>">
                            <input type="hidden" name="nomeprod" value="<?php echo htmlspecialchars($record['nome']); ?>">
                            <input type="hidden" name="imm" value="<?php echo htmlspecialchars($record['immagine'] ?? ''); ?>">
                            <button type="submit" name="prod_cat" class="btn">Gestisci categorie</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    echo '</div></div>';
    
}



if($mostramodale){?>

<div class="overlay-modale">
    <div class="contenuto-modale contenuto-modale-grande" >
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="form-personalizzata">
            <div class="text-center mb-3">
                <?php if(!empty($modelem['immagine'])){ ?>
                    <img src="<?php echo htmlspecialchars($modelem['immagine'] ?? ''); ?>" alt="Immagine prodotto" style="max-height:120px;">
                <?php }else{ ?>
                    <img src="../images/placeholder_prodnondisp.png" alt="Immagine non disponibile" style="max-height:120px;">
                <?php } ?>
            </div>
            <h5 class="scheda-titolo">Modifica le informazioni:</h5>
            
            <div class="mb-3">
                <label for="codice_mod">Codice prodotto</label> <br>
                <input type="text" name="codice_mod"  class="form-control" value="<?php echo htmlspecialchars($modelem['codice']);?>" pattern="^P[A-Z0-9]{5}" maxlength="6"  required>
            </div>
            
            <div class="mb-3">
                <label for="nome_prod_mod">Nome prodotto</label> <br>
                <input type="text" name="nome_prod_mod"  class="form-control" value="<?php echo htmlspecialchars($modelem['nome']);?>" maxlength="30"  required>
            </div>
            <div class="mb-3">
                <label for="desc_mod">Descrizione</label> <br>
                <input type="text-area" name="desc_mod"  class="form-control" value="<?php echo htmlspecialchars($modelem['descrizione']);?>"  required>
            </div>
            <div class="mb-3">
                <label for="imm_mod">Immagine</label> <br>
                <input type="text" name="imm_mod"  class="form-control" value="<?php echo htmlspecialchars($modelem['immagine'] ?? '');?>">
            </div>
            <input type="hidden" name="idprod" value="<?php echo htmlspecialchars($modelem['codice']); ?>">
            <button type="submit" name="modifica_prod" class="btn btn-success">Conferma</button>
            <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="btn btn-secondary ms-2">Annulla</a>
        </form>
    </div>
</div>
<?php
}
?>



</div>

<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>