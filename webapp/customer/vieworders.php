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

if(isset($_POST['ordine_id']) && in_array($_POST['ordine_id'], array_column(fetch_query(visualizza_ordini($_SESSION['cid'])), 'codice'), true)){


    $arr = dettagli_ordine($_POST['ordine_id']); 
    $tot = 0;

    $det_prod = fetch_query($arr[0]);
    $det_cliente = fetch_query($arr[1]); 

    if(count($det_prod) == 0){
    ?>    
        <div class="alert alert-warning text-center mt-5" role="alert">
                <p>L'ordine non contiene alcun prodotto</p>
        </div>
    <?php
    }else{
    ?>  
        <div class="container">
            <table class="table table-bordered table-striped text-center mt-5">
                <thead class="table-dark">
                    <tr>
                        <th>Prodotto</th>
                        <th>Negozio</th>
                        <th>Prezzo unitario</th>
                        <th>Pezzi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach($det_prod as $record){ 
                        $tot += $record['pezzi'] * $record['prezzo_unitario']; ?>
                        <tr>
                            <td><?php echo htmlspecialchars($record['nome']); ?></td>
                            <td><?php echo htmlspecialchars($record['via_civico'] . ", " . $record['citta']); ?></td>
                            <td><?php echo htmlspecialchars($record['prezzo_unitario']); ?> €</td>
                            <td><?php echo htmlspecialchars($record['pezzi']); ?></td>
                        </tr>
                    <?php } ?>
                    <tr class="table-secondary">
                        <td colspan="3" class="text-end">Totale:</td>
                        <td><?php echo htmlspecialchars(number_format($tot, 2, ',', '.')); ?> €</td>
                    </tr>

                </tbody>
            </table>

            <div class="alert alert-info text-center" role="alert">
                <?php
                if($det_cliente[0]['sconto'] > 0){ ?>
                    <p>Sconto applicato: <?php echo htmlspecialchars($det_cliente[0]['sconto']); ?>%</p>
                    <p>Totale scontato: <?php echo htmlspecialchars($det_cliente[0]['totale_scontato'])?> €</p>
                <?php }else{ ?>
                    <p>Nessuno sconto applicato</p>
                <?php } ?>
                <p>Consegna in: <?php echo htmlspecialchars($det_cliente[0]['via_civico'] . ", " . $det_cliente[0]['citta']); ?></p>
                <p>Intestatario: <?php echo htmlspecialchars($det_cliente[0]['nome'] . " " . $det_cliente[0]['cognome']); ?></p>
            </div>
                
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
                <button type="submit" class="btn btn-link p-0 "><i class="bi bi-arrow-left freccia-indietro"></i></button>
            </form>

        </div>
    <?php    
    }

}else{

    $res = visualizza_ordini($_SESSION['cid']);
    $ordini = Array();

    if($res){
        while($row = pg_fetch_assoc($res)){
            $ordini[] = $row; 
        }
    }

    if(count($ordini) == 0){ ?>
        <div class="container mt-4">
            <div class="alert alert-warning text-center" role="alert">
                    <p>Non hai effettuato ordini.</p>
            </div>
        </div>
    <?php
    }else{ ?>

    <div class="container mt-4">

        <table class="table table-bordered table-striped text-center">
            <thead class="table-dark">
                <tr>
                    <th>Numero ordine</th>
                    <th>Data ordine</th>
                    <th>Data consegna</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach($ordini as $record){ ?>

                    <tr>

                        <td>
                            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>">
                                <input type="hidden" name="ordine_id" value="<?php echo htmlspecialchars($record['codice']);?>">
                                <button type="submit" class="btn btn-link p-0"><?php echo htmlspecialchars("#" . $record['codice']); ?></button>
                            </form>
                        </td>
                        <td><?php echo htmlspecialchars($record['data_ordine']); ?></td>
                        <td><?php echo htmlspecialchars($record['data_consegna']); ?></td>
                    </tr>
                    
        <?php } ?>

            </tbody>
        </table>
    </div>



    <?php
    }
}





?>

<?php include_once("../components/script_bstrp.php");?>
</body>