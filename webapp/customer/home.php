<?php
// ini_set("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$negozio = isset($_SESSION['negozio_filtri']) ? $_SESSION['negozio_filtri'] : "";
$nomeprod =isset($_SESSION['nomeprod_filtri']) ? $_SESSION['nomeprod_filtri'] : "";
$ordinamento = isset($_SESSION['ordinamento_filtri']) ? $_SESSION['ordinamento_filtri'] : "";
$categoria = isset($_SESSION['filtro_cat']) ? $_SESSION['filtro_cat'] : "";

$mostramodale = false;
$modelem = []; 

$success_msg = "";
$error_msg = "";

include_once("../lib/functions.php");
check_login();
include_once("../lib/query_functions.php");

include_once("../components/head.php"); 
?>

<body>
    
<?php
include_once("../components/navbar_customer.php");

if(isset($_POST, $_POST['filtri'])){
    if(isset($_SESSION['filtri_customer'])){
        $_SESSION['filtri_customer'] = !$_SESSION['filtri_customer'];
    }else{
        $_SESSION['filtri_customer'] = false;
    }
}
?>

<div class="container mt-4 contenitore-form-ricerca"> 

    <div class="d-flex justify-content-end mb-2">
        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
            <button type="submit" name="filtri" class="btn btn-primary">
                <i class="bi bi-filter"></i>
            </button>
        </form>
    </div>
    
    <?php
    if(!isset($_SESSION['filtri_customer']) || $_SESSION['filtri_customer']){
        include_once("../components/form_products.php");
    }
    ?>
</div>

<?php



if(isset($_POST) && isset($_POST['sort'], $_POST['prodname'], $_POST['negozio'], $_POST['filtro_cat'])){
    $negozio = $_POST['negozio'];
    $nomeprod = $_POST['prodname'];
    $ordinamento = $_POST['sort'];
    $categoria = $_POST['filtro_cat'];
}

if(isset($_POST['mostramodale'])){
    $modelem = [
        'idprod'    => $_POST['idprod'],
        'idnegozio' => $_POST['idnegozio'],
        'pezzi'     => $_POST['pezzi'],
        'nome_prod' => $_POST['nomeprod'],
        'immagine'  => $_POST['immagine'],
    ];
    $mostramodale = true;
    unset($_POST['mostramodale']); 
}

if(isset($_POST['aggiungi_carrello'])){
    $array = [
        'idprod' => $_POST['idprod'],
        'idnegozio' => $_POST['idnegozio'],
        'qt' => $_POST['quantita']
    ];

    $res = aggiungicarrello($_SESSION['cid'], $array['idnegozio'], $array['idprod'], $array['qt']);

    unset($_POST['aggiungi_carrello']);

    if($res || empty($res)){
        $success_msg = "Prodotto inserito nel carrello con successo";
    }else{
        $error_msg = "Errore: " . $res; 
    }
}

if(!empty($success_msg)){?>
<div class="container mt-5">
        <div class="alert alert-success text-center" role="alert">
            <p><?php echo htmlspecialchars($success_msg);?> </p>
        </div>
    </div>
<?php
}

if(!empty($error_msg)){?>
<div class="container mt-5">
        <div class="alert alert-danger text-center" role="alert">
            <p><?php echo htmlspecialchars($error_msg);?> </p>
        </div>
    </div>
<?php
}

$_SESSION['negozio_filtri'] = $negozio;
$_SESSION['nomeprod_filtri'] = $nomeprod;
$_SESSION['ordinamento_filtri'] = $ordinamento;
$_SESSION['filtro_cat'] = $categoria;


$result = select_prodotti($negozio, $nomeprod, $ordinamento, $categoria); 
if($result && pg_num_rows($result) > 0){
    echo '<div class="container mt-5">
            <div class="row gx-4 gy-5">';
    
    while($row = pg_fetch_assoc($result)){
        ?>
        <div class="col-sm-6 col-md-4 col-lg-3 d-flex">
            <div class="card h-100 scheda-prodotto">
                
                <div class="scheda-immagine-wrapper">
                    <?php if(!is_null($row['immagine'])){ ?>
                        <img src="<?php echo htmlspecialchars($row['immagine'] ?? ''); ?>" alt="Immagine <?php echo htmlspecialchars($row['nome_prod']); ?>">
                    <?php } else { ?>
                        <img src="../images/placeholder_prodnondisp.png" alt="Immagine non disponibile">
                    <?php } ?>
                </div>

                <div class="card-body p-3 d-flex flex-column">
                    <h5 class="scheda-titolo"><?php echo htmlspecialchars($row['nome_prod']); ?></h5>
                    <p class="scheda-descrizione"><?php echo htmlspecialchars($row['descrizione']); ?></p>
                    
                    <div class="scheda-dettagli">
                        <small><strong>Negozio in:</strong> <?php echo htmlspecialchars($row['via']); ?>, <?php echo htmlspecialchars($row['citta']); ?></small>
                        <small><strong>Disponibilità:</strong> <?php echo htmlspecialchars($row['pezzi']); ?> pz.</small>
                    </div>

                    <div class="scheda-prezzo">
                        <?php echo htmlspecialchars(number_format($row['prezzo'], 2, ',', '.')); ?> €
                    </div>
                
                    <div class="scheda-pulsante-wrapper">
                        <form method="POST" action="<?php $_SERVER['PHP_SELF'];?>">
                            <input type="hidden" name="idprod" value="<?php echo htmlspecialchars($row['prodotto']); ?>">
                            <input type="hidden" name="idnegozio" value="<?php echo htmlspecialchars($row['negozio']); ?>">
                            <input type="hidden" name="immagine" value="<?php echo htmlspecialchars($row['immagine'] ?? ''); ?>">
                            <input type="hidden" name="nomeprod" value="<?php echo htmlspecialchars($row['nome_prod']); ?>">
                            <input type="hidden" name="pezzi" value="<?php echo htmlspecialchars($row['pezzi']); ?>">
                            <button type="submit" name="mostramodale" class="btn"><i class="bi bi-cart-plus-fill"></i> Aggiungi al carrello</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
    echo '</div></div>';

} else {
?>
    <div class="container mt-5">
        <div class="alert alert-danger text-center" role="alert">
            <p>Nessun prodotto disponibile con i filtri di ricerca impostati.</p>
        </div>
    </div>
<?php 
}



if($mostramodale){ ?>

<div class="overlay-modale">
    <div class="contenuto-modale">
        <form method="POST" action="" class="form-personalizzata">
            <div class="text-center mb-3">
                <?php if(!empty($modelem['immagine'])){ ?>
                    <img src="<?php echo htmlspecialchars($modelem['immagine'] ?? ''); ?>" alt="Immagine prodotto" style="max-height:120px;">
                <?php }else{ ?>
                    <img src="../images/placeholder_prodnondisp.png" alt="Immagine non disponibile" style="max-height:120px;">
                <?php } ?>
            </div>
            <h5 class="mb-2"><?php echo htmlspecialchars($modelem['nome_prod']); ?></h5>
            <div class="mb-3">
                <label for="quantita">Quantità:</label>
                <input type="number" name="quantita" id="quantita" min="1" max="<?php echo htmlspecialchars($modelem['pezzi']); ?>" value="1" class="form-control" style="width:100px;display:inline-block;" required>
                <strong class="ms-2">Disponibilità: <?php echo htmlspecialchars($modelem['pezzi']); ?></strong>
            </div>
            <input type="hidden" name="idprod" value="<?php echo htmlspecialchars($modelem['idprod']); ?>">
            <input type="hidden" name="idnegozio" value="<?php echo htmlspecialchars($modelem['idnegozio']); ?>">
            <button type="submit" name="aggiungi_carrello" class="btn btn-success">Conferma</button>
            <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="btn btn-secondary ms-2">Annulla</a>
        </form>
    </div>
</div>


<?php
}
?>



<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>