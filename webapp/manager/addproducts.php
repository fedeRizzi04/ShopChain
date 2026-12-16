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
$codnegozio = $_SESSION['negozio_inventario']; 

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

$_SESSION['nomeprod_filtri'] = $nomeprod;



if(isset($_POST, $_POST['mostra_modale'])){


    $modelem = [
        'idprod'    => $_POST['idprod'],
        'idnegozio' => $_POST['idnegozio'],
        'nome_prod' => $_POST['nomeprod'],
        'immagine'  => $_POST['immagine'],
    ];

    $mostramodale = true;
    unset($_POST['mostra_modale']); 

}

?>

<div class="container mt-5"> 
  <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-personalizzata">
        <li class="breadcrumb-item">
        <a href="/manager/home.php">Gestisci negozi</a>
        </li>
        <li class="breadcrumb-item">
        <form action="/manager/viewproducts_shop.php" method="POST" style="display:inline;">
            <input type="hidden" name="codnegozio" value="<?php echo htmlspecialchars($codnegozio); ?>">
            <button type="submit" class="btn btn-link p-0 m-0 align-baseline fs-6" style="text-decoration:underline; color:#0d6efd;">
            Magazzino
            </button>
        </form>
        </li>
        <li class="breadcrumb-item active" aria-current="page">Aggiungi prodotti</li>
    </ol>
</nav>

<?php
if(isset($_POST, $_POST['aggiungi_inventario'])){

    $negozio = $_POST['idnegozio'];
    $prezzo = $_POST['prezzo'];
    $prodotto = $_POST['idprod'];


    $res = aggiungi_prodotto_inventario($prodotto, $negozio, floatval($prezzo), 0);
    if($res){ ?>
        <div class="alert alert-success text-center" role="alert">
            <p>Operazione completata con successo</p>
        </div>
    <?php
    }else{ ?>
        <div class="alert alert-danger text-center" role="alert">
            <p>Errore nell'inserimento del prodotto, riprovare</p>
        </div>
    <?php
    }
    unset($_POST['aggiungi_inventario']);
}
?>

<div class="mt-4 contenitore-form-ricerca"> 

    <div class="d-flex justify-content-end mb-2">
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
$res = select_prodotti_non_inventario($codnegozio, $nomeprod); 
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
        <div class="col-sm-6 col-md-4 col-lg-3 d-flex">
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
                    
                    <div class="scheda-pulsante-wrapper">
                        <form method="POST" action="<?php $_SERVER['PHP_SELF'];?>">
                            <input type="hidden" name="idprod" value="<?php echo htmlspecialchars($record['codice']); ?>">
                            <input type="hidden" name="idnegozio" value="<?php echo htmlspecialchars($codnegozio); ?>">
                            <input type="hidden" name="immagine" value="<?php echo htmlspecialchars($record['immagine'] ?? ''); ?>">
                            <input type="hidden" name="nomeprod" value="<?php echo htmlspecialchars($record['nome']); ?>">
                            <button type="submit" name="mostra_modale" class="btn">Aggiungi al magazzino</button>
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
    <div class="contenuto-modale">
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="text-center mb-3">
                <?php if(!empty($modelem['immagine'])){ ?>
                    <img src="<?php echo htmlspecialchars($modelem['immagine'] ?? ''); ?>" alt="Immagine prodotto" style="max-height:120px;">
                <?php }else{ ?>
                    <img src="../images/placeholder_prodnondisp.png" alt="Immagine non disponibile" style="max-height:120px;">
                <?php } ?>
            </div>
            <h5 class="mb-2"><?php echo htmlspecialchars($modelem['nome_prod']); ?></h5>
            <div class="mb-3">
                <label for="prezzo">Imposta il prezzo:</label>
                <input type="number" name="prezzo" min="0" value="0" step="0.01" inputmode="decimal" class="form-control " style="width:120px;display:inline-block;" required> €
            </div>
            <input type="hidden" name="idprod" value="<?php echo htmlspecialchars($modelem['idprod']); ?>">
            <input type="hidden" name="idnegozio" value="<?php echo htmlspecialchars($modelem['idnegozio']); ?>">
            <button type="submit" name="aggiungi_inventario" class="btn btn-success">Conferma</button>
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