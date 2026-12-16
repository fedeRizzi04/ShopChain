<?php
// ini_set("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/query_functions.php");
check_login();

include_once("../components/head.php"); 
$fatture = null;



echo "<body>";
?>




<div class="container mt-5"> 
  <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>

<?php

if(isset($_POST, $_POST['mostra_fatture'])){ ?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-personalizzata">
      <li class="breadcrumb-item"><a href="/manager/showsuppliers.php"?>Fornitore e fatture</a></li>
      <li class="breadcrumb-item active" aria-current="page">Fatture</li>
    </ol>
</nav>


<?php
  $codfornitore = $_POST['codfornitore'];
  $viafornitore = $_POST['viafornitore'];
  $cittafornitore = $_POST['cittafornitore'];


  $res = fatture_fornitore($codfornitore);
  $fatture = fetch_query($res);


  if(count($fatture) == 0){ ?>
    <div class="alert alert-warning text-center" role="alert">
      <p>Non ci sono fatture associate al fornitore in <?php echo htmlspecialchars($viafornitore . ", " . $cittafornitore);?> </p>
    </div>
  <?php
  }else{ 
    
    ?>
    <h3 class="stile-header">Fatture associate al fornitore in <?php echo htmlspecialchars($viafornitore . ", " . $cittafornitore);?></h3>
  <?php
  }
}

if(isset($_POST, $_POST['visualizza_fatture_negozio'])){ ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-personalizzata">
      <li class="breadcrumb-item"> <a href="<?php echo htmlspecialchars("/manager/" . $_SESSION['ultima_page_negozio']);?>">Gestisci negozi</a> </li>
      <li class="breadcrumb-item active" aria-current="page">Fatture negozio</li>
    </ol>
</nav>
<?php
    $codnegozio = $_POST['codnegozio'];
    $vianegozio = $_POST['vianegozio'];
    $cittanegozio = $_POST['cittanegozio'];

    $res = fatture_negozio($codnegozio);
    $fatture = fetch_query($res);
    
    if(count($fatture) == 0){ ?>
        <div class="alert alert-warning text-center" role="alert">
            <p>Non ci sono fatture associate al negozio in <?php echo htmlspecialchars($vianegozio . ", " . $cittanegozio);?> </p>
        </div>
    <?php
    }else{ 
        
        ?>
        <h3 class="stile-header">Fatture associate al negozio in <?php echo htmlspecialchars($vianegozio . ", " . $cittanegozio);?></h3>
    <?php
}
}

if(!is_null($fatture) && count($fatture) > 0){ ?>
    <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Numero</th>
                    <th>Nome fornitore</th>
                    <th>Data</th>
                    <th>Ora</th>
                    <th>Data di consegna</th>
                    <th>Codice negozio</th>
                    <th>Via negozio</th>
                    <th>Città negozio</th>
                    <th>Codice prodotto</th>
                    <th>Nome prodotto</th>
                    <th>Pezzi</th>
                    <th>Totale</th>
                </tr>
            </thead>
            <tbody>
            <?php
            foreach($fatture as $record){ ?>
                <tr>
                <td>#<?php echo htmlspecialchars($record['numero']); ?></td>
                <td><?php echo htmlspecialchars($record['nomefornitore']); ?></td>
                <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($record['dataora']))); ?></td>
                <td><?php echo htmlspecialchars(date('H:i', strtotime($record['dataora']))); ?></td>
                <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($record['data_consegna']))); ?></td>
                <td><?php echo htmlspecialchars($record['codnegozio']); ?></td>
                <td><?php echo htmlspecialchars($record['vianegozio']); ?></td>
                <td><?php echo htmlspecialchars($record['cittanegozio']); ?></td>
                <td><?php echo htmlspecialchars($record['codprodotto']); ?></td>
                <td><?php echo htmlspecialchars($record['nome']); ?></td>
                <td><?php echo htmlspecialchars($record['pezzi']); ?></td>
                <td><?php echo htmlspecialchars($record['totale']); ?> €</td>
                </tr>
            <?php            
            }
            ?>
            </tbody>
    </table>
<?php
}
?>
</div>

<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>