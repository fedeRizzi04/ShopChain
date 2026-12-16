<?php
// ini_set("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/query_functions.php"); 
check_login(); 

include_once("../components/head.php");
include_once("../components/navbar_customer.php"); 

echo "<body>"; 

if(isset($_POST, $_POST['rimuovi_tutto_carrello'])){
    cancella_carrello($_SESSION['cid']);
    unset($_POST['rimuovi_tutto_carrello']);
}

if(isset($_POST, $_POST['rimuovi_carrello'])){
    rimozione_elementi_carrello($_SESSION['cid'], $_POST['negozio_id'], $_POST['prod_id']);
    unset($_POST['rimuovi_carrello']);
}

if(isset($_POST, $_POST['modifica_quant'])){
    modifica_pezzi_carrello(intval($_POST['pezzi_modifica']), $_SESSION['cid'], $_POST['negozio_modifica'], $_POST['prod_modifica']);
    unset($_POST['modifica_quant']);
}

if(isset($_POST, $_POST['piazza_ordine'])){

    $sconto = isset($_POST['sconto_ordine']) ? intval($_POST['sconto_ordine']) : 0;  
    $data = $_POST['data_consegna_ordine'];
    $msg = piazza_ordine($_SESSION['cid'], $sconto, $data); 
    unset($_POST['piazza_ordine']);
    if(empty($msg)){
    ?>
        
        <div class="container mt-4">
            <div class="alert alert-success text-center" role="alert">
                <p>Ordine effettuato con successo!</p>
            </div>
        </div> 
    <?php } else{ ?> 
        <div class="container mt-4">
            <div class="alert alert-danger text-center" role="alert">
                <p><?php echo htmlspecialchars($msg);?></p>
            </div>
        </div> 
    <?php } ?> 
<?php
}


$cart = Array();
$totale = 0;
$res = visualizzacarrello($_SESSION['cid']); 

if($res){
    while($row = pg_fetch_assoc($res)){
        $cart[] = $row;
        $totale += $row['prezzo'] * $row['pezzi'];
    }
}
if(count($cart) == 0){
?>
<div class="container mt-4">

    <div class="alert alert-warning text-center" role="alert">
        <p>Il tuo carrello è vuoto</p>
    </div>
</div>
<?php } else{ ?>

<div class="container mt-4">

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Prodotto</th>
                <th>Negozio</th>
                <th>Prezzo</th>
                <th>Quantità</th>
                <th>Totale</th>
                <th>Rimuovi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach($cart as $record){ ?>
                <tr>
                    <td> <?php echo htmlspecialchars($record['nomeprod']);?> </td>
                    <td> <?php echo htmlspecialchars($record['via_civico'] . ", " . $record['citta']);?> </td>
                    <td> <?php echo htmlspecialchars($record['prezzo'] . "€");?> </td>
                    <td> 
                        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
                            <input type="hidden" name="prod_modifica" value="<?php echo htmlspecialchars($record['prodotto']);?>">
                            <input type="hidden" name="negozio_modifica" value="<?php echo htmlspecialchars($record['negozio']);?>">
                            <input type="hidden" name="cliente_modifica" value="<?php echo htmlspecialchars($_SESSION['cid']);?>">
                            <input type="number" name="pezzi_modifica" value="<?php echo htmlspecialchars($record['pezzi']);?>" min="1" max="<?php echo htmlspecialchars($record['disp']);?>" class="input-piccolo">
                            <button type="submit" name="modifica_quant" class="btn btn-sm btn-warning">Modifica</button>
                        </form>    
                    </td>
                    <td> <?php echo htmlspecialchars(number_format($record['prezzo'] * $record['pezzi'], 2) .  "€");?> </td>
                    <td>
                        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
                            <input type="hidden" name="prod_id" value="<?php echo htmlspecialchars($record['prodotto']);?>">
                            <input type="hidden" name="negozio_id" value="<?php echo htmlspecialchars($record['negozio']);?>">
                            <input type="hidden" name="cliente_id_rimozione" value="<?php echo htmlspecialchars($_SESSION['cid']);?>">
                            <button type="submit" name="rimuovi_carrello" class="btn btn-sm btn-danger">Rimuovi</button>
                        </form>
                    </td>
                </tr>

            <?php
            } 
            ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-end table-secondary">Totale</th>
                <th class="table-secondary"><?php echo htmlspecialchars(number_format($totale, 2) . "€"); ?></th>
                <th>
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
                        <input type="hidden" name="cliente_id_rimozione" value="<?php echo htmlspecialchars($_SESSION['cid']);?>">
                        <button type="submit" name="rimuovi_tutto_carrello" class="btn btn-danger btn-sm">Rimuovi tutto</button>
                    </form>
                </th>
                <th colspan="2" class="table-secondary"></th>
            </tr>
        </tfoot>
    </table>



    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" class="d-flex align-items-center gap-3 mt-3">
        <input type="hidden" name="cid" value="<?php echo htmlspecialchars($_SESSION['cid']);?>">
        <button type="submit" name="piazza_ordine" class="btn btn-success"><i class="bi bi-cart-check"></i> Conferma ordine</button>
        <div class="ms-2">
            <select name="data_consegna_ordine" id="data_consegna_ordine" class="form-select d-inline-block" style="width:auto; min-width:180px;">
                <option value="">Scegli la data di consegna</option>
                <?php
                $res = prossimi_giorni_consegna();
                if($res && pg_num_rows($res) > 0){
                    while($row = pg_fetch_assoc($res)){ ?>
                        <option value="<?php echo htmlspecialchars($row['giorno']);?>"><?php echo htmlspecialchars($row['giorno']);?></option>
                    <?php }
                }
                ?>
            </select>
        </div>
        <?php
        $puntitessera = punti_tessera_cliente($_SESSION['cid']);

        if($puntitessera >= 100){ ?>
            <div class="ms-2">
                <select name="sconto_ordine" id="sconto_ordine" class="form-select d-inline-block" style="width:auto; min-width:180px;">
                    <option value="0">Applica sconto (nessuno)</option>
                    <?php option_sconto($puntitessera);?> 
                </select>
            </div>
        <?php } ?>
    </form>



</div>



<?php
}?>



<?php include_once("../components/script_bstrp.php");?>
</body>