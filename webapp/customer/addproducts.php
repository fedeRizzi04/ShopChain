<?php
ini_set ("display_errors", "On"); 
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


<div class="container mt-3"> 
<?php
include_once("../components/form_products.php");
?>
</div>

<?php
if(isset($_POST) && isset($_POST['sort'], $_POST['prodname'], $_POST['negozio'])){
    $negozio = $_POST['negozio'];
    $nomeprod = $_POST['prodname'];
    $ordinamento = $_POST['sort'];
}

$result = select_prodotti($negozio, $nomeprod, $ordinamento); 
// i.prodotto, i.negozio, i.prezzo, i.pezzi, p.nome as nome_prod, p.descrizione, p.immagine, n.via_civico as via, n.citta
if($result){
    echo '<div class="container mt-5">
            <div class="row justify-content-center gx-2 gy-3">';
    while($row = pg_fetch_assoc($result)){
        ?>
        <div class="col-sm-6 col-md-4 mb-2">
            <div class="card h-100" style="max-width: 16rem;">
                <?php 
                if(!is_null($row['immagine'])){ ?>
                <img src="<?php echo $row['immagine']; ?>" class="card-img-top" alt="Immagine prodotto" style="height:100px;object-fit:contain;">
                <?php 
                }
                ?>
                <div class="card-body p-2">
                    <h5 class="card-title" style="font-size:1rem;"><?php echo $row['nome_prod']; ?></h5>
                    <p class="card-text" style="font-size:0.9rem;"><?php echo $row['descrizione']; ?></p>
                    <p class="card-text" style="font-size:0.9rem;">
                        <small class="text-muted">
                            <strong>Negozio in:</strong> <?php echo $row['via']; ?>, <?php echo $row['citta']; ?> <br>
                        </small>
                        <small class="text-muted">
                            <strong>Prezzo:</strong> <?php echo $row['prezzo']; ?>€ <br>
                        </small>
                        <small class="text-muted">
                            <strong>Disponibilità:</strong> <?php echo $row['pezzi']; ?> <br>
                        </small>
                    </p>
                
                    <form method="POST" action="/customer/addtocart.php">
                        <input type="hidden" name="idprod" value=<?php echo $row['prodotto'];?>>
                        <input type="hidden" name="idnegozio" value=<?php echo $row['negozio'];?>>
                        <input type="hidden" name="prezzo" value=<?php echo $row['prezzo'];?>>
                        <input type="hidden" name="pezzi" value=<?php echo $row['pezzi'];?>>
                        <button type="submit" class="btn btn-primary">Aggiungi al carrello</button>
                    </form>
                </div>
            
            </div>
        </div>
        <?php
    }
    echo '</div></div>';


}else{
?>
    <div class="alert alert-danger" role="alert">
        <p>Nessun prodotto disponibile con i filtri di ricerca<p>
    </div>
<?php 
}
?>



<?php
include_once("../components/script_bstrp.php");
?>
</body>