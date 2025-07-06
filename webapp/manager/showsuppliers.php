<?php
ini_set("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/query_functions.php");
check_login();

include_once("../components/head.php"); 


echo "<body>";

include_once("../components/navbar_manager.php");




$res = fornitori(); 
$fornitori = fetch_query($res); 

if(count($fornitori) == 0){

?>

<div class="container mt-3">
        <div class="alert alert-warning text-center" role="alert">
            <p>Nessun fornitore disponibile</p>
        </div>
</div>

<?php
}else{
    echo '<h5 class="stile-header container text-center">Elenco dei fornitori</h5>';
    echo '<div class="container mt-3">
            <div class="row gx-4 gy-5">';
    foreach($fornitori as $record){ 
?>
        <div class="col-sm-6 col-md-4 col-lg-3 d-flex">
            <div class="card h-100 scheda-prodotto">

                <div class="scheda-immagine-wrapper">
                    <img src="../images/fornitore.png" alt="Immagine non disponibile">
                </div>
                <div class="card-body p-3 d-flex flex-column">
                    <h5 class="scheda-titolo"><?php echo $record['via_civico'] . ", " . $record['citta']; ?></h5>
                    <div class="scheda-dettagli">
                        <small><strong>Partita IVA:</strong> <?php echo $record['piva']; ?></small>
                    </div>
                    <div class="scheda-pulsante-wrapper d-flex gap-2">
                        <form method="POST" action="/manager/viewproducts_supplier.php" class="mb-0">
                            <input type="hidden" name="codfornitore" value="<?php echo $record['piva']; ?>">
                            <input type="hidden" name="viafornitore" value="<?php echo $record['via_civico']; ?>">
                            <input type="hidden" name="cittafornitore" value="<?php echo $record['citta']; ?>">
                            <button type="submit" name="mostraprodotti_fornitore" class="btn btn-primary btn-sm">Mostra magazzino</button>
                        </form>
                        <form method="POST" action="/manager/showinvoices.php" class="mb-0">
                            <input type="hidden" name="codfornitore" value="<?php echo $record['piva']; ?>">
                            <input type="hidden" name="viafornitore" value="<?php echo $record['via_civico']; ?>">
                            <input type="hidden" name="cittafornitore" value="<?php echo $record['citta']; ?>">
                            <button type="submit" name="mostra_fatture" class="btn btn-info btn-sm">Mostra fatture</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
<?php
    }    echo '</div></div>';
}
?>
</div>
<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>