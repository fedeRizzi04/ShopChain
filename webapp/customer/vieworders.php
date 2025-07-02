<?php
ini_set("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/query_functions.php"); 
check_login(); 

include_once("../components/head.php");
include_once("../components/navbar_customer.php"); 

echo "<body>"; 

if(isset($_POST, $_POST['ordine_id'])){

    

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
                            <form method="POST" action="<?php echo $_SERVER['PHP_SELF'];?>">
                                <input type="hidden" name="ordine_id" value="<?php echo $record['codice'];?>">
                                <button type="submit" class="btn btn-link p-0"><?php echo "#" . $record['codice']; ?></button>
                            </form>
                        </td>
                        <td><?php echo $record['data_ordine']; ?></td>
                        <td><?php echo $record['data_consegna']; ?></td>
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