<?php
// ini_set("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/query_functions.php");
check_login();

include_once("../components/head.php"); 
$res = null;

echo "<body>"; 
?>

<div class="container mt-5"> 

<h1 class="text-center banner-benvenuto"> Benvenuto <?php echo htmlspecialchars($_SESSION['user'])?></h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-personalizzata">
                <li class="breadcrumb-item"> <a href="/manager/managecustomers.php">Gestisci clienti</a> </li>
                <li class="breadcrumb-item"> <a href="/manager/viewcards.php">Visualizza tesserati</a> </li>

<?php
if(isset($_POST, $_POST['sopra300'])){?>

                <li class="breadcrumb-item active" aria-current="page">Tesserati con più di 300 punti</li>
            </ol>
        </nav>
<?php
    $res = info_tessere_300punti();
    if(pg_num_rows($res) == 0){ ?>
        
        <div class="alert alert-warning text-center" role="alert">
            <p>Nessun cliente ha più di 300 punti</p>
        </div>

    <?php
    }else{
        echo '<h5 class="stile-header">Elenco dei clienti con più di 300 punti</h5>';
    }
}



if(isset($_POST, $_POST['negozi_chiusi'])){?>

                <li class="breadcrumb-item active" aria-current="page">Tesserati in negozi chiusi</li>
            </ol>
        </nav>
<?php
    $res = info_tessere_negozi_chiusi();
    if(pg_num_rows($res) == 0){ ?>
        <div class="alert alert-warning text-center" role="alert">
            <p>Nessun cliente ha una tessera associata ad un negozio chiuso</p>
        </div>
    <?php
    }else{
        echo '<h5 class="stile-header">Elenco dei clienti con una tessera associata a negozi chiusi</h5>';
    }
}
?>

<?php
if(!is_null($res) && pg_num_rows($res) > 0){ 
    $tesserati = fetch_query($res);
?>
        <table class="table table-bordered table-striped">
            <thead>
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
                <?php foreach ($tesserati as $row){ ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['cf'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['nome']); ?></td>
                        <td><?php echo htmlspecialchars($row['cognome']); ?></td>
                        <td><?php echo htmlspecialchars($row['via_civico']); ?></td>
                        <td><?php echo htmlspecialchars($row['username'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['citta']); ?></td>
                        <td><?php echo htmlspecialchars($row['punti'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($row['data_richiesta']); ?></td>
                        <td><?php echo htmlspecialchars($row['vianegozio']); ?></td>
                        <td><?php echo htmlspecialchars($row['cittanegozio']); ?></td>
                        <td><?php echo htmlspecialchars(($row['attivo'] == "t" ? 'Sì' : 'No')); ?></td>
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