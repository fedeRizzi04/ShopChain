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

$nomepers = isset($_SESSION['nomepers_filtri']) ? $_SESSION['nomepers_filtri'] : "";
$cognomepers = isset($_SESSION['cognomepers_filtri']) ? $_SESSION['cognomepers_filtri'] : "";

$mostramodale = false;
$modalecreaaccount = false;


$modelem = [];


echo "<body>"; 

if(isset($_POST, $_POST['filtri_man_cust'])){
    if(isset($_SESSION['filtri_manager_cust'])){
        $_SESSION['filtri_manager_cust'] = !$_SESSION['filtri_manager_cust'];
    }else{
        $_SESSION['filtri_manager_cust'] = false;
    }
}


if(isset($_POST, $_POST['nomecliente'], $_POST['cognomecliente']) ){
    $nomepers = $_POST['nomecliente'];
    $cognomepers = $_POST['cognomecliente'];
}

$_SESSION['nomepers_filtri'] = $nomepers;
$_SESSION['cognomepers_filtri'] = $cognomepers;


if(isset($_POST, $_POST['modale_visualizza_tessera'])){


    $modelem = [
        'idcliente' => $_POST['idcliente'],
        'cfcliente' => $_POST['cfcliente'],
        'puntitessera' => $_POST['puntitessera'],
        'vianegozio' => $_POST['vianegozio'],
        'cittanegozio' => $_POST['cittanegozio'],
        'nome' => $_POST['nome'],
        'cognome' => $_POST['cognome']
    ];

    $mostramodale = true;
    unset($_POST['modale_visualizza_tessera']);

}

if(isset($_POST, $_POST['modale_crea_account'])){

    $idcliente = $_POST['idcliente'];

    $modalecreaaccount = true;

    unset($_POST['modale_crea_account']);
}

?>

<div class="container mt-5"> 
   <?php include_once("../components/navbar_manager.php");?>



<div class="mt-4 contenitore-form-ricerca"> 

    <div class="d-flex justify-content-between mb-2">

        <div class="d-flex">
            <a href="/registration.php" class="btn btn-success"> 
                <i class="bi bi-plus-square-fill"></i> Inserisci nuovi clienti
            </a>

            <a href="/manager/viewcards.php" class="btn btn-info ms-2">
                <i class="bi bi-card-text"></i> Visualizza tesserati
            </a>
        </div>

        <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST">
            <button type="submit" name="filtri_man_cust" class="btn btn-primary">
                <i class="bi bi-filter"></i>
            </button>
        </form>
    </div>
    
    <?php
    if(!isset($_SESSION['filtri_manager_cust']) || $_SESSION['filtri_manager_cust']){
        include_once("../components/form_manager_person.php");
    }
    ?>
</div>

<?php
if(isset($_POST, $_POST['disabilita'])){

    $username_utente = $_POST['usercliente'];

    $res = abilita_disabilita_utente($username_utente, true);

    if($res){
        ?>
        <div class="alert alert-success text-center mt-3" role="alert">
            <p>Utente disabilitato correttamente</p>
        </div>
        <?php
    }else{
        ?>
        <div class="alert alert-danger text-center mt-3" role="alert">
            <p>Errore durante la disabilitazione dell'utente</p>
        </div>
        <?php 
    } 
}

if(isset($_POST, $_POST['abilita'])){

    $username_utente = $_POST['usercliente'];

    $res = abilita_disabilita_utente($username_utente, false);

    if($res){
        ?>
        <div class="alert alert-success text-center mt-3" role="alert">
            <p>Utente abilitato correttamente</p>
        </div>
        <?php
    }else{
        ?>
        <div class="alert alert-danger text-center mt-3" role="alert">
            <p>Errore durante l'abilitazione dell'utente</p>
        </div>
        <?php 
    } 
}

if(isset($_POST, $_POST['inserisci_utente_dopomod'])){

    $idcliente = $_POST['idcliente'];
    $username = $_POST['username_ins'];
    $password = $_POST['password_ins'];

    $res = inserisci_utente_cliente($username, $password, $idcliente);

    if(empty($res)){
        ?>
        <div class="alert alert-success text-center mt-3" role="alert">
            <p>Account creato correttamente</p>
        </div>
        <?php
        
    }else{
        ?>
        <div class="alert alert-danger text-center mt-3" role="alert">
            <p><?php echo htmlspecialchars($res); ?></p>
        </div>
        <?php 
    } 

    unset($_POST['inserisci_utente_dopomod']);
}
?>



<?php
$res = cliente_tessera($nomepers, $cognomepers);
if(pg_num_rows($res) == 0){ ?>
    <div class="alert alert-warning text-center" role="alert">
      <p>Non sono presenti clienti con i seguenti filtri di ricerca sul nome: "<?php echo htmlspecialchars($nomepers);?>" e sul cognome: "<?php echo htmlspecialchars($cognomepers);?>"</p>
    </div>
<?php
}else{
    $clienti = fetch_query($res);?>
        <h3 class="stile-header">Clienti con i filtri impostati</h3>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Codice fiscale</th>
                    <th>Nome</th>
                    <th>Cognome</th>
                    <th>Via e civico</th>
                    <th>Citta</th>
                    <th>Tessera</th>
                    <th>Nome utente</th>
                    <th>Azioni</th>
                    <th>Ordini</th>
                </tr>
            </thead>
            <tbody>
            <?php
            foreach($clienti as $record){ ?>
                <tr>
                    <td><?php echo htmlspecialchars($record['cf'] ?? '');?></td>
                    <td><?php echo htmlspecialchars($record['nome']);?></td>
                    <td><?php echo htmlspecialchars($record['cognome']);?></td>

                    <td> <?php echo htmlspecialchars($record['via_civico']);?></td>

                    <td> <?php echo htmlspecialchars($record['citta']);?></td>

                    <td> 
                        <?php 
                        if(is_null($record['punti'])){?>
                            <form action="/manager/opencard.php" method="POST" >
                                <input type="hidden" name="idcliente" value="<?php echo htmlspecialchars($record['id']);?>">
                                <input type="hidden" name="cfcliente" value="<?php echo htmlspecialchars($record['cf'] ?? '');?>">
                                <input type="hidden" name="nomecliente" value="<?php echo htmlspecialchars($record['nome']);?>">
                                <input type="hidden" name="cognomecliente" value="<?php echo htmlspecialchars($record['cognome']);?>">
                                <button type="submit" name="associa_tessera" class="btn btn-sm btn-info">Associa tessera</button> 
                            </form>
                        <?php
                        }else{ ?>

                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']);?>" method="POST" >

                                <input type="hidden" name="idcliente" value="<?php echo htmlspecialchars($record['id']);?>">
                                <input type="hidden" name="cfcliente" value="<?php echo htmlspecialchars($record['cf'] ?? '');?>">
                                <input type="hidden" name="nome" value="<?php echo htmlspecialchars($record['nome']);?>">
                                <input type="hidden" name="cognome" value="<?php echo htmlspecialchars($record['cognome']);?>">
                                <input type="hidden" name="puntitessera" value="<?php echo htmlspecialchars($record['punti'] ?? '');?>">
                                <input type="hidden" name="vianegozio" value="<?php echo htmlspecialchars($record['via_negozio'] ?? '');?>">
                                <input type="hidden" name="cittanegozio" value="<?php echo htmlspecialchars($record['citta_negozio'] ?? '');?>">

                                <button type="submit" name="modale_visualizza_tessera" class="btn btn-sm btn-light">Visualizza tessera</button>
                            </form>
                        <?php
                        }
                        
                        ?>
                
                    </td>

                    <td>
                        <?php 
                        if(is_null($record['username'])){ ?>
                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                                <input type="hidden" name="idcliente" value="<?php echo htmlspecialchars($record['id']);?>">
                                <button type="submit" name="modale_crea_account" class="btn btn-sm btn-secondary">Crea account</button>
                            </form>
                        <?php
                        }else{ ?>
                            <?php echo htmlspecialchars($record['username'] ?? '');?>
                        <?php
                        }
                        ?>
                    </td>

                    <td>
                        <?php
                        if($record['disabilitato'] == "t"){?>
                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                                <input type="hidden" name="usercliente" value="<?php echo htmlspecialchars($record['username'] ?? '');?>">
                                <button type="submit" name="abilita" class="btn btn-sm btn-success">Abilita</button>
                            </form>
                        <?php
                        }else if($record['disabilitato'] == "f" && !is_null($record['username'])){?>
                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST">
                                <input type="hidden" name="usercliente" value="<?php echo htmlspecialchars($record['username'] ?? '');?>">
                                <button type="submit" name="disabilita" class="btn btn-sm btn-danger">Disabilita</button>
                            </form>
                        <?php
                        }
                        ?>
                    </td>
                        
                    <td>
                        <form action="/manager/custorder.php" method="POST">
                            <input type="hidden" name="idcliente" value="<?php echo htmlspecialchars($record['id']);?>">
                            <input type="hidden" name="nomecliente" value="<?php echo htmlspecialchars($record['nome']);?>">
                            <input type="hidden" name="cognomecliente" value="<?php echo htmlspecialchars($record['cognome']);?>">
                            <button type="submit" name="mostra_ordini_cliente" class="btn btn-sm btn-primary">Mostra ordini</button>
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
    


if($mostramodale){?>

<div class="overlay-modale">
    <div class="contenuto-modale" >
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="form-personalizzata">
            <div class="text-center mb-3">
            
                <img src="../images/tessera.png" alt="Immagine non disponibile" style="max-height:120px;">
                
            </div>
            <h5 class="scheda-titolo">Informazioni sulla tessera del cliente:</h5>

            <div class="scheda-dettagli">
                <p><strong>Nome:</strong> <?php echo htmlspecialchars($modelem['nome']); ?></p>
                <p><strong>Cognome:</strong> <?php echo htmlspecialchars($modelem['cognome']); ?></p>
                <p><strong>Codice Fiscale:</strong> <?php echo htmlspecialchars($modelem['cfcliente']); ?></p>
                <p><strong>Negozio associato:</strong> <?php echo htmlspecialchars($modelem['vianegozio'] . ", " . $modelem['cittanegozio']); ?></p>
            </div>

            <div class="scheda-prezzo">
                <p><strong>Punti accumulati:</strong> <?php echo htmlspecialchars($modelem['puntitessera']); ?></p>
            </div>
            <div class="text-center">
                <button type="submit" name="chiudi_modale" class="btn btn-secondary">Chiudi</button>
            </div>
        </form>
    </div>
</div>
<?php
}

if($modalecreaaccount){ ?>

<div class="overlay-modale">
    <div class="contenuto-modale" >
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="form-personalizzata">
            <h5 class="text-center mb-3">Crea account per il cliente</h5>
            <input type="hidden" name="idcliente" value="<?php echo htmlspecialchars($idcliente); ?>">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control"  name="username_ins" maxlength="32"  required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control"  name="password_ins" required>
            </div>
            <div class="mb-3">

            <button type="submit" name="inserisci_utente_dopomod" class="btn btn-success">Conferma</button>
            <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="btn btn-secondary ms-2">Annulla</a>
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