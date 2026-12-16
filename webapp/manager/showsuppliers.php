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

            <div class="scheda-immagine-wrapper position-relative">
                <img src="../images/fornitore.png" alt="Immagine non disponibile">
                <?php if ($record['attivo'] == "t"){ ?>
                    <span class="badge bg-success position-absolute top-0 start-0 m-2">Attivo</span>
                <?php }else{ ?>
                    <span class="badge bg-danger position-absolute top-0 start-0 m-2">Non attivo</span>
                <?php } ?>
            </div>
            <div class="card-body p-3 d-flex flex-column">
                <h5 class="scheda-titolo"><?php echo htmlspecialchars($record['nome']); ?></h5>
                <div class="scheda-dettagli">
                    <small><strong>Locazione:</strong> <?php echo htmlspecialchars($record['via_civico'] . ", " . $record['citta']); ?></small>                        
                    <small><strong>Partita IVA:</strong> <?php echo htmlspecialchars($record['piva']); ?></small>
                    <small><strong>Email</strong> <?php echo htmlspecialchars($record['email']); ?></small>
                </div>
                <div class="scheda-pulsante-wrapper d-flex gap-2">
                <form method="POST" action="/manager/viewproducts_supplier.php" class="mb-0">
                    <input type="hidden" name="codfornitore" value="<?php echo htmlspecialchars($record['piva']); ?>">
                    <input type="hidden" name="viafornitore" value="<?php echo htmlspecialchars($record['via_civico']); ?>">
                    <input type="hidden" name="cittafornitore" value="<?php echo htmlspecialchars($record['citta']); ?>">
                    <button type="submit" name="mostraprodotti_fornitore" class="btn btn-primary btn-sm">Mostra magazzino</button>
                </form>
                <form method="POST" action="/manager/showinvoices.php" class="mb-0">
                    <input type="hidden" name="codfornitore" value="<?php echo htmlspecialchars($record['piva']); ?>">
                    <input type="hidden" name="viafornitore" value="<?php echo htmlspecialchars($record['via_civico']); ?>">
                    <input type="hidden" name="cittafornitore" value="<?php echo htmlspecialchars($record['citta']); ?>">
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