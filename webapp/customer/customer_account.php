<?php
// ini_set("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error_msg = "";
$success_msg = "";

include_once("../lib/query_functions.php"); 
check_login(); 

include_once("../components/head.php");

echo "<body>";

include_once("../components/navbar_customer.php"); 
$mostramodale = false;
$tessera = false;


if(isset($_POST, $_POST['modale_indirizzo'])){ 
    $mostramodale = true;
    unset($_POST['modale_indirizzo']);
}

if(isset($_POST, $_POST['modifica_indirizzo'])){
    $res = modifica_indirizzo_cliente($_SESSION['cid'], $_POST['via_civico'], $_POST['citta']);
    if($res){?>
       <div class="container mt-2">
            <div class="alert alert-success text-center" role="alert">
                <p>Indirizzo di consegna modificato correttamente</p>
            </div>
        </div>
    <?php
    }else{ ?>
         <div class="container mt-2">
            <div class="alert alert-warning text-center" role="alert">
                <p><?php pg_last_error(); ?></p>
            </div>
        </div>
    <?php }

    unset($_POST['modifica_indirizzo']); 
}

if(isset($_POST, $_POST['cambia_password'])){

    
    $usr = $_SESSION['user'];
    $psw = $_POST['oldpsw'];
    $arr = login($usr, $psw); 
    if(is_null($arr[0]) || is_null($arr[1])){
        $error_msg = "Password errata, ripetere la procedura"; 
    }else if(!empty($arr[2])){
        $error_msg = $arr[2]; 
    }else{
        $success_msg = "loggato"; 
    }

    if(!empty($error_msg)){
        ?>
        <div class="container">
            <div class="alert alert-danger text-center mt-2" role="alert">
                <p><?php echo htmlspecialchars($error_msg); ?></p>
            </div>
        </div>
        <?php
    }

    if(!empty($success_msg)){
        $res = cambia_password($_SESSION['user'], $_POST['newpsw']); 

        if($res){
            ?>
        <div class="container">
            <div class="alert alert-success text-center mt-2" role="alert">
                <p>Password modificata correttamente</p>
            </div>
        </div>
        <?php
        }
    }


}


?>
<div class="container mt-3">

    <?php
    $res = indirizzo_cliente($_SESSION['cid']);
    $indirizzo = fetch_query($res); 
    ?>

    <div class="row">
        <div class="card p-3 col-6">

            <div class="mb-5">
                <p>Le tue informazioni di consegna</p>
            </div>
            <div class="card-body text-center">
                <div class="mb-2">
                    <strong>Indirizzo:</strong>
                    <span><?php echo htmlspecialchars($indirizzo[0]['via_civico']); ?></span>
                </div>
                <div class="mb-2">
                    <strong>Città:</strong>
                    <span><?php echo htmlspecialchars($indirizzo[0]['citta']); ?></span>
                </div>
                <div class="scheda-pulsante-wrapper">
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" class="form-personalizzata">
                        <button type="submit" name="modale_indirizzo" class="btn btn-primary btn-sm">
                            Modifica indirizzo
                        </button>
                    </form>
                </div>
            </div>
        </div>



        <div class="col-6">
            <?php
            include_once("../components/card_cp.php");
            ?>
        </div>

    </div>
</div>


<?php 
if($mostramodale){ ?>
    <div class="overlay-modale">
        <div class="contenuto-modale">
            <form method="POST" action="<?php $_SERVER['PHP_SELF'];?>" class="form-personalizzata P-3">
                <div class="mb-3">
                    <input type="text" id="via_civico" name="via_civico" maxlength="100" class="form-control" placeholder="Inserisci il tuo indirizzo">
                </div>
                <div class="mb-3">
                    <input type="text" id="citta" name="citta" maxlength="30" class="form-control" placeholder="Inserisci la città">
                </div>

                <input type="hidden" name="idcliente" value="<?php echo htmlspecialchars($_SESSION['cid']); ?>">

                <div class="d-flex justify-content-center">
                    <input type="submit" name="modifica_indirizzo" class="btn btn-success me-2" value="Salva">
                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="btn btn-secondary">Annulla</a>
                </div>
            </form>
        </div>
    </div>
<?php 
} 

$res = restituisci_tessera($_SESSION['cid']);
if(pg_num_rows($res) > 0){
    $record_tessera = fetch_query($res); 
    ?>
    <div class="container mt-2">
        <div class="d-flex justify-content-center">
                <div class="card h-100 scheda-prodotto">
                    
                    <div class="scheda-immagine-wrapper">
                        
                        <img src="../images/tessera.png" alt="Immagine non disponibile">
                        
                    </div>

                    <div class="card-body p-3 d-flex flex-column">
                        
                        
                        <div class="scheda-dettagli">
                            <small><strong>Tessera emessa dal negozio in </strong> <?php echo htmlspecialchars($record_tessera[0]['via_civico']); ?>, <?php echo htmlspecialchars($record_tessera[0]['citta']); ?></small>
                            <small><strong>Emessa in data:</strong> <?php echo htmlspecialchars($record_tessera[0]['data_richiesta']); ?></small>
                        </div>

                        <div class="scheda-prezzo">
                            <?php echo htmlspecialchars($record_tessera[0]['punti'] ?? ''); ?> pt
                        </div>
                    </div>
                </div>
            </div>
        </div>


<?php
}
include_once("../components/script_bstrp.php");
?>
</body>
</html>