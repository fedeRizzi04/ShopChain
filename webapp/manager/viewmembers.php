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
        <h1 class="text-center banner-benvenuto"> Benvenuto <?php echo $_SESSION['user']?></h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-personalizzata">
                <li class="breadcrumb-item"> <a href=<?php echo "/manager/" . $_SESSION['ultima_page_negozio'];?>>Gestisci negozi</a> </li>
                <li class="breadcrumb-item active" aria-current="page">Visualizza tesserati</li>
            </ol>
    </nav>

<?php // arrivo qua da mostra tesserati nella card di un negozio
if(isset($_POST, $_POST['mostratesserati'])){ 
    $codnegozio = $_POST['codnegozio']; 
    $vianegozio = $_POST['vianegozio'];
    $cittanegozio = $_POST['cittanegozio'];
    $res = tesserati_negozio($codnegozio);

    if(pg_num_rows($res) == 0){ ?>
        
        <div class="alert alert-warning text-center" role="alert">
            <p>Nessun cliente ha una tessera associata al negozio in <?php echo $vianegozio . ", " . $cittanegozio;?></p>
        </div>

    <?php
    }else{
        echo '<h5 class="stile-header">Tesserati del negozio ' . $codnegozio . ' in ' . $vianegozio . ', ' . $cittanegozio . '</h5>';
        $tesserati = fetch_query($res);?> 

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Codice fiscale</th>
                    <th>Nome</th>
                    <th>Cognome</th>
                    <th>Via e civico</th>
                    <th>Citta</th>
                    <th>Nome utente</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach($tesserati as $record){ ?>
                    <tr>
                        <td><?php echo $record['cf']; ?></td>
                        <td><?php echo $record['nome']; ?></td>
                        <td><?php echo $record['cognome']; ?></td>
                        <td><?php echo $record['via_civico']; ?></td>
                        <td><?php echo $record['citta']; ?></td>
                        <td>
                        <?php
                         $stampa = !is_null($record['username']) ? $record['username'] : ""; 
                         echo $stampa;
                         ?>  
                        </td>
                    </tr>
                <?php
                } ?>
            </tbody>
        </table>
    <?php
    }
    unset($_POST['mostratesserati']); 
}

?>





</div>

<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>