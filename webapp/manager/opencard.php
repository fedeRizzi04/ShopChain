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


echo "<body>"; 
?>

<div class="container mt-5"> 
  <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>

  <nav aria-label="breadcrumb">
    <ol class="breadcrumb breadcrumb-personalizzata">
        <li class="breadcrumb-item"> <a href="/manager/managecustomers.php">Gestisci clienti</a> </li>
        <li class="breadcrumb-item active" aria-current="page">Associa tessera</li>
    </ol>
</nav>

<?php

if(isset($_POST, $_POST['inserisci_tessera'])){ 
    $data_richiesta = $_POST['data_richiesta'];
    $negozio = $_POST['negozio'];
    $idcliente = $_POST['idcliente'];

    
    $res = associa_tessera($idcliente, $data_richiesta, $negozio);
    if(empty($res)){
        ?>
        <div class="alert alert-success text-center" role="alert">
            <p>Tessera associata con successo al cliente.</p>
        </div>
        <?php
    }else{
        ?>
        <div class="alert alert-danger text-center" role="alert">
            <p>Errore nell'associazione della tessera: <?php echo htmlspecialchars($res); ?></p>
        </div>
        <?php
    }    
}

if(isset($_POST, $_POST['associa_tessera'])){ 
    $idcliente = $_POST['idcliente'];
    $cfcliente = $_POST['cfcliente'];
    $nomecliente = $_POST['nomecliente'];
    $cognomecliente = $_POST['cognomecliente'];
    ?>
    
    <h5 class="stile-header">Inserisci i dati per la tessera del cliente <?php echo htmlspecialchars($nomecliente . $cognomecliente) ?></h5>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" class="form-personalizzata">

    <div class="row mb-3">
        <label for="datarichiesta" class="col-sm-4 col-form-label form-label">Inserisci la data della richiesta della tessera</label>
        <div class="col-sm-8">
        <input type="date" class="form-control" name="data_richiesta" required>
        </div>
    </div>

    <div class="row mb-3">
        <label for="negozio" class="col-sm-4 col-form-label form-label">Scegli il negozio da associare</label>
        <div class="col-sm-8">
            <select name="negozio" class="form-select">
                <?php option_negozio(true); ?>
            </select>
        </div>
    </div>

    <div class="text-center">
        <button type="submit" name="inserisci_tessera" class="btn btn-primary">Conferma</button>
    </div>
    <input type="hidden" name="idcliente" value="<?php echo htmlspecialchars($idcliente); ?>">
    </form>

<?php
}
?>

</div>

<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>