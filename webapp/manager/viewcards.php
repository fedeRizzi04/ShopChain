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

<div class="container mt-5"> 
        <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-personalizzata">
                <li class="breadcrumb-item"> <a href="/manager/managecustomers.php">Gestisci clienti</a> </li>
                <li class="breadcrumb-item active" aria-current="page">Visualizza tesserati</li>
            </ol>
        </nav>

<?php
$res = info_tessere();

if(pg_num_rows($res) == 0){ ?>
    
    <div class="alert alert-warning text-center" role="alert">
        <p>Nessun cliente ha una tessera associata ad un negozio</p>
    </div>
<?php
}else{
    echo '<h5 class="stile-header">Elenco dei clienti con una tessera associata</h5>';
    $tesserati = fetch_query($res);?>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>CF Cliente</th>
                <th>Nome</th>
                <th>Cognome</th>
                <th>Via Cliente</th>
                <th>Username</th>
                <th>Città Cliente</th>
                <th>Punti</th>
                <th>Data Richiesta</th>
                <th>Via Negozio</th>
                <th>Città Negozio</th>
                <th>Attivo</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($tesserati as $row): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['cf'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['nome']); ?></td>
                    <td><?php echo htmlspecialchars($row['cognome']); ?></td>
                    <td><?php echo htmlspecialchars($row['viacliente']); ?></td>
                    <td><?php echo htmlspecialchars($row['username'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['cittacliente']); ?></td>
                    <td><?php echo htmlspecialchars($row['punti'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($row['data_richiesta']); ?></td>
                    <td><?php echo htmlspecialchars($row['vianegozio']); ?></td>
                    <td><?php echo htmlspecialchars($row['cittanegozio']); ?></td>
                    <td><?php echo htmlspecialchars($row['attivo'] == "t"? 'Sì' : 'No'); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
<?php
}?>
    <div class="d-flex justify-content-center mt-4 gap-3">
        <form action="/manager/viewcardsfilter.php" method="POST">
            <button type="submit" name="sopra300"  class="btn btn-primary">Visualizza clienti con più di 300 pt</button>
        </form>
        <form action="/manager/viewcardsfilter.php" method="POST">
            <input type="hidden" name="filter" value="negozichiusi">
            <button type="submit" name="negozi_chiusi" class="btn btn-secondary">Visualizza tessere associate a negozi chiusi</button>
        </form>
    </div>


</div>

<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>