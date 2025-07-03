<?php
ini_set("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/functions.php");
check_login();
include_once("../lib/query_functions.php");

include_once("../components/head.php"); 


echo "<body>";
?>

<div class="container mt-5"> 
  <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo $_SESSION['user']?></h1>

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-personalizzata">
      <li class="breadcrumb-item"><a href="/manager/home.php">Visualizza negozi</a></li>
      <li class="breadcrumb-item active" aria-current="page">Inventario</li>
    </ol>
</nav>


<?php
if(isset($_POST, $_POST['mostraprodotti'])){
  $codnegozio = $_POST['codnegozio'];
  $res = info_negozio($codnegozio); 
  $negozio = fetch_query($res);

  $res2 = inventario_negozio($codnegozio);
  $inventario = fetch_query($res2);


  if(count($inventario) == 0){ ?>
    <div class="alert alert-warning text-center" role="alert">
      <p>Il negozio in <?php echo $negozio[0]['via_civico'] . ", " . $negozio[0]['citta'];?> non ha alcun prodotto nell'inventario</p>
    </div>
  <?php
  }else{ 
    
    ?>
    <h3 class="stile-header">Inventario del negozio in <?php echo $negozio[0]['via_civico'] . ", " . $negozio[0]['citta']?></h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Codice prodotto</th>
                <th>Nome prodotto</th>
                <th>Prezzo</th>
                <th>Quantità</th>
            </tr>
        </thead>
        <tbody>
          <?php
          foreach($inventario as $record){ ?>
            <tr>
              <td><?php echo $record['codice'];?></td>
              <td><?php echo $record['nome'];?></td>
              <td>
                <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
                  <input type="number" name="nuovo_prezzo" value="<?php echo $record['prezzo'];?>" min="0" class="input-piccolo">
                  <input type="hidden" name="negozio_modifica" value="<?php echo $record['negozio'];?>">
                  <input type="hidden" name="prodotto_modifica" value="<?php echo $record['codice'];?>">
                  <button type="submit" name="modifica_prezzo" class="btn btn-sm btn-warning">Modifica</button>
                </form>
              </td>

              <td class="d-flex justify-content-between align-items-center">
                <?php echo $record['pezzi'];?>
                <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
                  <input type="hidden" name="negozio_rif" value="<?php echo $record['negozio'];?>">
                  <input type="hidden" name="prodotto_rif" value="<?php echo $record['codice'];?>">
                  <button type="submit" name="ordine_fornitore" class="btn btn-sm btn-success">Rifornisci</button>
                </form>
              </td>
            </tr>
          <?php            
          }
          ?>

        </tbody>
    </table>
  <?php
  }

}

?>




</div>


<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>