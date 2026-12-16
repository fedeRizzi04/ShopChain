<?php
// ini_set("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/functions.php");
check_login();
include_once("../lib/query_functions.php");

include_once("../components/head.php"); 

$mostramodale = false;
$modelem = [];


$modalerimozione = false;


echo "<body>";
?>

<div class="container mt-5"> 
  <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-personalizzata">
      <li class="breadcrumb-item"><a href="<?php echo htmlspecialchars("/manager/" . $_SESSION['ultima_page_negozio']);?>">Gestisci negozi</a></li>
      <li class="breadcrumb-item active" aria-current="page">Magazzino</li>
    </ol>
</nav>


<?php

if(isset($_POST, $_POST['rimuovi_inventario'])){
  $modalerimozione = true;
  $modelem = [
        'codnegozio'    => $_POST['codnegozio'],
        'codprodotto' => $_POST['prodotto_rim']
    ];
  unset($_POST['rimuovi_inventario']);
}

if(isset($_POST, $_POST['rimozione_confermata'])){
  $prodotto = $_POST['idprodotto_rim'];
  $negozio = $_POST['idnegozio_rim'];

  $res = rimuovi_prodotto_inventario($prodotto, $negozio);
  if($res){?>
    <div class="alert alert-success text-center" role="alert">
      <p>Operazione completata con successo</p>
    </div>
  <?php
  }else{ ?>

    <div class="alert alert-danger text-center" role="alert">
      <p>Errore nella rimozione del prodotto</p>
    </div>
    
  <?php
  }
  unset($_POST['rimozione_confermata']);

}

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
      <p><?php echo htmlspecialchars($res); ?></p>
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
  $_SESSION['negozio_inventario'] = $codnegozio;
  $res = info_negozio($codnegozio); 
  $negozio = fetch_query($res);

  $res2 = inventario_negozio($codnegozio);
  $inventario = fetch_query($res2);


  if(count($inventario) == 0){ ?>
    <div class="alert alert-warning text-center" role="alert">
      <p>Il negozio in <?php echo htmlspecialchars($negozio[0]['via_civico'] . ", " . $negozio[0]['citta']);?> non ha alcun prodotto nel magazzino</p>
    </div>
  <?php
  }else{ 
    
    ?>
    <h3 class="stile-header">Magazzino del negozio in <?php echo htmlspecialchars($negozio[0]['via_civico'] . ", " . $negozio[0]['citta'])?></h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Codice prodotto</th>
                <th>Nome prodotto</th>
                <th>Prezzo</th>
                <th>Quantità</th>
                <th>Rimuovi</th>
            </tr>
        </thead>
        <tbody>
          <?php
          foreach($inventario as $record){ ?>
            <tr>
              <td><?php echo htmlspecialchars($record['codice']);?></td>
              <td><?php echo htmlspecialchars($record['nome']);?></td>
              <td>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
                  <input type="number" name="nuovo_prezzo" value="<?php echo htmlspecialchars($record['prezzo']);?>" min="0" step="0.01" inputmode="decimale" class="input-piccolo">
                  <input type="hidden" name="negozio_modifica" value="<?php echo htmlspecialchars($record['negozio']);?>">
                  <input type="hidden" name="prodotto_modifica" value="<?php echo htmlspecialchars($record['codice']);?>">
                  <button type="submit" name="modifica_prezzo" class="btn btn-sm btn-warning">Modifica</button>
                  <input type="hidden" name="codnegozio" value="<?php echo htmlspecialchars($codnegozio);?>">
                </form>
              </td>

              <td class="d-flex justify-content-between align-items-center">
                <?php echo htmlspecialchars($record['pezzi']);?>
                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
                  <input type="hidden" name="negozio_rif" value="<?php echo htmlspecialchars($record['negozio']);?>">
                  <input type="hidden" name="prodotto_rif" value="<?php echo htmlspecialchars($record['codice']);?>">
                  <button type="submit" name="modale_rif" class="btn btn-sm btn-success">Rifornisci</button>
                  <input type="hidden" name="codnegozio" value="<?php echo htmlspecialchars($codnegozio);?>">
                </form>
              </td>

              <td>
                <?php if($record['pezzi'] == 0){?>
                  <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">

                    <input type="hidden" name="codnegozio" value="<?php echo htmlspecialchars($codnegozio);?>">
                    <input type="hidden" name="prodotto_rim" value="<?php echo htmlspecialchars($record['codice']);?>">
                    <button type="submit" name="rimuovi_inventario" class="btn btn-sm btn-danger">Rimuovi</button>

                  </form>
                  <?php } ?>
              </td>
              

            </tr>
          <?php            
          }
          ?>

        </tbody>
    </table>
  <?php
  }
  if($_SESSION['ultima_page_negozio'] == "home.php"){ ?>
    <div class="d-flex justify-content-end mb-3">
      <a href="/manager/addproducts.php" class="btn btn-primary">
        <i class="bi bi-bag-plus-fill"></i> Aggiungi prodotti
      </a>
    </div>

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
                    <img src="<?php echo htmlspecialchars($prod[0]['immagine'] ?? ''); ?>" alt="Immagine prodotto" style="max-height:120px;">
                <?php }else{ ?>
                    <img src="../images/placeholder_prodnondisp.png" alt="Immagine non disponibile" style="max-height:120px;">
                <?php } ?>
            </div>
            <h5 class="mb-2"><?php echo htmlspecialchars($prod[0]['nome']); ?></h5>
            <div class="mb-3">
                <label for="quantita">Quantità da rifornire:</label>
                <input type="number" name="quantita_rif" id="quantita" min="1" value="1" class="form-control" style="width:100px;display:inline-block;" required>
            </div>

            <input type="hidden" name="idprodotto_rif" value="<?php echo htmlspecialchars($modelem['codprodotto']); ?>">
            <input type="hidden" name="idnegozio_rif" value="<?php echo htmlspecialchars($modelem['codnegozio']); ?>">
            <button type="submit" name="rifornisci_prodotto" class="btn btn-success">Conferma</button>

            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="display:inline;">
              <input type="hidden" name="codnegozio" value="<?php echo htmlspecialchars($modelem['codnegozio']); ?>">
              <button type="submit" class="btn btn-secondary ms-2">Annulla</button>
            </form>
        </form>
    </div>
  </div>

<?php
}


if($modalerimozione){?>
  <div class="overlay-modale">
    <div class="contenuto-modale">
        <form method="POST" action="">
          <input type="hidden" name="codnegozio" value="<?php $modelem['codnegozio']; ?>">

            <h5 class="mb-2">Sei sicuro di voler rimuovere il prodotto con codice <?php echo htmlspecialchars($modelem['codprodotto']);?>?</h5>
            
            <input type="hidden" name="idprodotto_rim" value="<?php echo htmlspecialchars($modelem['codprodotto']); ?>">
            <input type="hidden" name="idnegozio_rim" value="<?php echo htmlspecialchars($modelem['codnegozio']); ?>">
            <div class="mb-3">
                <label for="quantita">Dovrai poi riaggiungerlo e rifornire il prodotto tramite un fornitore</label>
            </div>
            <button type="submit" name="rimozione_confermata" class="btn btn-success">Conferma</button>
            
            <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="display:inline;">
              <input type="hidden" name="codnegozio" value="<?php echo htmlspecialchars($modelem['codnegozio']); ?>">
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