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
?>

<div class="container mt-3">

    <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>

    <nav aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-personalizzata">
            <li class="breadcrumb-item"><a href="/manager/managecustomers.php">Gestisci clienti</a></li>



<?php
if(isset($_POST, $_POST['ordine_id'])){ ?>

            <li class="breadcrumb-item"><a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>">Ordini cliente</a></li>
            <li class="breadcrumb-item active" aria-current="page">Dettagli ordine</li>
        </ol>
    </nav>

<?php


    $arr = dettagli_ordine($_POST['ordine_id']); 
    $tot = 0;

    $det_prod = fetch_query($arr[0]);
    $det_cliente = fetch_query($arr[1]); // solo una riga ha, $det_cliente[0] contiene le informazioni.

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
        </div>
    <?php    
    }

}else{ ?>
            <li class="breadcrumb-item active" aria-current="page">Ordini cliente</li>
        </ol>
    </nav>
<?php
    $idcliente = null;
    $nomecliente = "";
    $cognomecliente = "";

    
   if(isset($_POST, $_POST['mostra_ordini_cliente'])){ ?>
<?php
        $idcliente = $_POST['idcliente'];
        $nomecliente = $_POST['nomecliente'];
        $cognomecliente = $_POST['cognomecliente'];
        $_SESSION['infocliente'] = array(
            'id' => $idcliente,
            'nome' => $nomecliente,
            'cognome' => $cognomecliente
        );
    }else{
        $idcliente = $_SESSION['infocliente']['id'];
        $nomecliente = $_SESSION['infocliente']['nome'];
        $cognomecliente = $_SESSION['infocliente']['cognome'];
    }
    

    $res = visualizza_ordini($idcliente);
    $ordini = fetch_query($res);

    if(count($ordini) == 0){ ?>
        <div class="alert alert-warning text-center" role="alert">
                <p>Il cliente <?php echo htmlspecialchars($nomecliente . " " . $cognomecliente); ?> non ha effettuato ordini</p>
        </div>
    <?php
    }else{ ?>
        <h5 class="stile-header container text-center">Ordini di <?php echo htmlspecialchars($nomecliente . " " . $cognomecliente); ?></h5>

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
    <?php
    }
}
?>

</div>





<?php include_once("../components/script_bstrp.php");?>
</body>