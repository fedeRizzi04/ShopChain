<?php
// FILE ORIGINALE ADATTATO CON LE CLASSI CSS

ini_set("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$negozio = "";
$nomeprod = "";
$ordinamento = ""; 

include_once("../lib/functions.php");
check_login();
include_once("../lib/query_functions.php");

include_once("../components/head.php"); 
?>

<body>
    
<?php
include_once("../components/navbar_customer.php");
?>

<div class="container mt-4"> 
    <div class="contenitore-form-ricerca">
        <?php
        include_once("../components/form_products.php");
        ?>
    </div>
</div>

<?php
if(isset($_POST) && isset($_POST['sort'], $_POST['prodname'], $_POST['negozio'])){
    $negozio = $_POST['negozio'];
    $nomeprod = $_POST['prodname'];
    $ordinamento = $_POST['sort'];
}

$result = select_prodotti($negozio, $nomeprod, $ordinamento); 
if($result && pg_num_rows($result) > 0){
    echo '<div class="container mt-5">
            <div class="row gx-4 gy-5">';
    
    while($row = pg_fetch_assoc($result)){
        ?>
        <div class="col-sm-6 col-md-4 col-lg-3 d-flex">
            <div class="card h-100 scheda-prodotto">
                
                <div class="scheda-immagine-wrapper">
                    <?php if(!is_null($row['immagine'])){ ?>
                        <img src="<?php echo $row['immagine']; ?>" alt="Immagine <?php echo $row['nome_prod']; ?>">
                    <?php } else { ?>
                        <img src="../images/placeholder_prodnondisp.png" alt="Immagine non disponibile">
                    <?php } ?>
                </div>

                <div class="card-body p-3 d-flex flex-column">
                    <h5 class="scheda-titolo"><?php echo htmlspecialchars($row['nome_prod']); ?></h5>
                    <p class="scheda-descrizione"><?php echo htmlspecialchars($row['descrizione']); ?></p>
                    
                    <div class="scheda-dettagli">
                        <small><strong>Negozio in:</strong> <?php echo $row['via']; ?>, <?php $row['citta']; ?></small>
                        <small><strong>Disponibilità:</strong> <?php echo $row['pezzi']; ?> pz.</small>
                    </div>

                    <div class="scheda-prezzo">
                        <?php echo number_format($row['prezzo'], 2, ',', '.'); ?> €
                    </div>
                
                    <div class="scheda-pulsante-wrapper">
                        <form method="POST" action="/customer/addtocart.php">
                            <input type="hidden" name="idprod" value="<?php echo $row['prodotto']; ?>">
                            <input type="hidden" name="idnegozio" value="<?php echo $row['negozio']; ?>">
                            <input type="hidden" name="prezzo" value="<?php echo $row['prezzo']; ?>">
                            <input type="hidden" name="pezzi" value="<?php echo $row['pezzi']; ?>">
                            <button type="submit" class="btn">Aggiungi al carrello</button>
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
        <div class="alert alert-danger" role="alert">
            <p>Nessun prodotto disponibile con i filtri di ricerca impostati.</p>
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