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

    while($row = pg_fetch_assoc($result)){
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <?php 
                if(!is_null($row['immagine'])){ ?>
                <img src="<?php echo $row['immagine']; ?>" class="card-img-top" alt="Immagine prodotto" style="height:200px;object-fit:contain;">
                <?php 
                }
                ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo $row['nome_prod']; ?></h5>
                    <p class="card-text"><?php echo $row['descrizione']; ?></p>
                    <p class="card-text">
                        <small class="text-muted">
                            Venduto da: <?php echo $row['via']; ?>, <?php echo $row['citta']; ?>
                        </small>
                        <small class="text-muted">
                            Prezzo: <?php echo $row['prezzo']; ?>
                        </small>
                        <small class="text-muted">
                            Disponibilità: <?php echo $row['pezzi']; ?>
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