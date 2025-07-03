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

$mostramodale = false;
$modelem = [];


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

if(isset($_POST, $_POST['rifornisci_prodotto'])){

  $negozio = $_POST['idnegozio_rif'];
  $prodotto = $_POST['idprodotto_rif']; 
  $pezzi =  $_POST['quantita_rif']; 

  $res = rifornimento_prodotto($negozio, $prodotto, $pezzi);

  if(empty($res)){ ?>
    <div class="alert alert-success text-center" role="alert">
      <p>Rifornimento effettuato con successo</p>
    </div>
  <?php
  }else{ ?>

    <div class="alert alert-danger text-center" role="alert">
      <p><?php echo $res; ?></p>
    </div>
    
  <?php
  }

  unset($_POST['rifornisci_prodotto']);
}

if(isset($_POST, $_POST['modifica_prezzo'])){

  $prezzo = floatval($_POST['nuovo_prezzo']);
  $negozio = $_POST['negozio_modifica'];
  $prodotto = $_POST['prodotto_modifica'];

  if($prezzo < 0){
    ?>
    <div class="alert alert-danger text-center" role="alert">
      <p>Il prezzo non può essere negativo</p>
    </div>

    <?php
  }else{
    $res = modifica_prezzo_inventario($negozio, $prodotto, $prezzo);
    if($res){
      ?>
      <div class="alert alert-success text-center" role="alert">
        <p>Prezzo del prodotto modificato con successo</p>
      </div>
      <?php
    }else{
      ?>
      <div class="alert alert-danger text-center" role="alert">
        <p>Errore nella modifica del prezzo del prodotto</p>
      </div>
      <?php 
    }

  }
  unset($_POST['modifica_prezzo']);
}


if(isset($_POST, $_POST['modale_rif'])){

  $mostramodale = true;
  $modelem = [
        'codnegozio'    => $_POST['negozio_rif'],
        'codprodotto' => $_POST['prodotto_rif']
    ];
  unset($_POST['modale_rif']); 

}


if(isset($_POST, $_POST['codnegozio'])){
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
                  <input type="number" name="nuovo_prezzo" value="<?php echo $record['prezzo'];?>" min="0" step="0.01" inputmode="decimale" class="input-piccolo">
                  <input type="hidden" name="negozio_modifica" value="<?php echo $record['negozio'];?>">
                  <input type="hidden" name="prodotto_modifica" value="<?php echo $record['codice'];?>">
                  <button type="submit" name="modifica_prezzo" class="btn btn-sm btn-warning">Modifica</button>
                  <input type="hidden" name="codnegozio" value=<?php echo $codnegozio;?>>
                </form>
              </td>

              <td class="d-flex justify-content-between align-items-center">
                <?php echo $record['pezzi'];?>
                <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
                  <input type="hidden" name="negozio_rif" value="<?php echo $record['negozio'];?>">
                  <input type="hidden" name="prodotto_rif" value="<?php echo $record['codice'];?>">
                  <button type="submit" name="modale_rif" class="btn btn-sm btn-success">Rifornisci</button>
                  <input type="hidden" name="codnegozio" value=<?php echo $codnegozio;?>>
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



if($mostramodale){ 
  
  $res = info_prodotto_modale($modelem['codprodotto']); 
  $prod = fetch_query($res);
  ?>

  <div class="overlay-modale">
    <div class="contenuto-modale">
        <form method="POST" action="">
          <input type="hidden" name="codnegozio" value="<?php $modelem['codnegozio']; ?>">

            <div class="text-center mb-3">
                <?php if(!empty($prod[0]['immagine'])){ ?>
                    <img src="<?php echo $prod[0]['immagine']; ?>" alt="Immagine prodotto" style="max-height:120px;">
                <?php }else{ ?>
                    <img src="../images/placeholder_prodnondisp.png" alt="Immagine non disponibile" style="max-height:120px;">
                <?php } ?>
            </div>
            <h5 class="mb-2"><?php echo $prod[0]['nome']; ?></h5>
            <div class="mb-3">
                <label for="quantita">Quantità da rifornire:</label>
                <input type="number" name="quantita_rif" id="quantita" min="1" value="1" class="form-control" style="width:100px;display:inline-block;" required>
            </div>

            <input type="hidden" name="idprodotto_rif" value="<?php echo $modelem['codprodotto']; ?>">
            <input type="hidden" name="idnegozio_rif" value="<?php echo $modelem['codnegozio']; ?>">
            <button type="submit" name="rifornisci_prodotto" class="btn btn-success">Conferma</button>

            <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>" style="display:inline;">
              <input type="hidden" name="codnegozio" value="<?php echo $modelem['codnegozio']; ?>">
              <button type="submit" class="btn btn-secondary ms-2">Annulla</button>
            </form>
        </form>
    </div>
  </div>

<?php
}

?>




</div>


<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>