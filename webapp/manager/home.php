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

$_SESSION['ultima_page_negozio'] = "home.php";


echo "<body>";

include_once("../components/navbar_manager.php");





if(isset($_POST, $_POST['archivia_negozio'])){
    $codice = $_POST['codnegozio_archivia'];
    $result = elimina_negozio($codice);

    if(empty($result)){?>
        <div class="container mt-3">
            <div class="alert alert-success text-center" role="alert">
                <p>Negozio archiviato con successo</p>
            </div>
        </div>
    <?php
    }else{ ?>
        <div class="container mt-3">
            <div class="alert alert-danger text-center" role="alert">
                <p><?php echo htmlspecialchars($result);?></p>
            </div>
        </div>
    <?php
    }
}

$res = negozi(true);
$negozi = fetch_query($res); 

if(count($negozi) == 0){

?>

<div class="container mt-3">
        <div class="alert alert-warning text-center" role="alert">
            <p>Nessun negozio attivo disponibile con i filtri di ricerca impostati.</p>
        </div>
</div>

<?php
}else{
    echo '<h5 class="stile-header container text-center">Negozi attivi</h5>';
    echo '<div class="container mt-3">
            <div class="row gx-4 gy-5">';
    foreach($negozi as $record){ 
?>
        <div class="col-sm-6 col-md-4 col-lg-3 d-flex">
            <div class="card h-100 scheda-prodotto">
                <div class="position-absolute top-0 end-0 m-2 d-flex flex-column align-items-end gap-2">
                    <form method="POST" action="/manager/home.php">
                        <input type="hidden" name="codnegozio_archivia" value="<?php echo htmlspecialchars($record['codice']); ?>">
                        <button type="submit" name="archivia_negozio" class="btn btn-sm btn-danger">
                            <i class="bi bi-archive-fill"></i> Archivia negozio
                        </button>
                    </form>
                    <form method="POST" action="/manager/showinvoices.php">
                        <input type="hidden" name="codnegozio" value="<?php echo htmlspecialchars($record['codice']); ?>">
                        <input type="hidden" name="vianegozio" value="<?php echo htmlspecialchars($record['via_civico']); ?>">
                        <input type="hidden" name="cittanegozio" value="<?php echo htmlspecialchars($record['citta']); ?>">
                        <button type="submit" name="visualizza_fatture_negozio" class="btn btn-sm btn-secondary">
                            <i class="bi bi-receipt"></i> Visualizza fatture
                        </button>
                    </form>
                </div>

                <div class="scheda-immagine-wrapper">
                    <img src="../images/negozio.png" alt="Immagine non disponibile">
                </div>
                <div class="card-body p-3 d-flex flex-column">
                    <h5 class="scheda-titolo"><?php echo htmlspecialchars($record['via_civico'] . ", " . $record['citta']); ?></h5>
                    <div class="scheda-dettagli">
                        <small><strong>Codice:</strong> <?php echo htmlspecialchars($record['codice']); ?></small>
                        <small><strong>Responsabile:</strong> <?php echo htmlspecialchars($record['responsabile']); ?></small> 
                        <small><strong>Email:</strong> <?php echo htmlspecialchars($record['email']); ?></small>
                    </div>
                    <div class="scheda-pulsante-wrapper d-flex gap-2">
                        <form method="POST" action="/manager/viewproducts_shop.php" class="mb-0">
                            <input type="hidden" name="codnegozio" value="<?php echo htmlspecialchars($record['codice']); ?>">
                            <button type="submit" name="mostraprodotti" class="btn btn-primary btn-sm">Mostra magazzino</button>
                        </form>
                        <form method="POST" action="/manager/viewmembers.php" class="mb-0">
                            <input type="hidden" name="codnegozio" value="<?php echo htmlspecialchars($record['codice']); ?>">
                            <input type="hidden" name="vianegozio" value="<?php echo htmlspecialchars($record['via_civico']); ?>">
                            <input type="hidden" name="cittanegozio" value="<?php echo htmlspecialchars($record['citta']); ?>">
                            <button type="submit" name="mostratesserati" class="btn btn-info btn-sm">Mostra tesserati</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
<?php
    }    echo '</div></div>';
}
?>

<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>