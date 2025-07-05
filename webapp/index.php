<?php
ini_set ("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

session_start(); 
$logged = null;
$arr = null;
$error_msg = ''; 
include_once('lib/functions.php');
include_once('components/head.php'); 


?> 


<?php
if(isset($_POST) && isset($_POST['usr']) && isset($_POST['psw'])){

    $usr = $_POST['usr'];
    $psw = $_POST['psw'];
    $arr = login($usr, $psw); 
    if(is_null($arr[0]) || is_null($arr[1])){
        $error_msg = "Credenziali errate, ripetere il login"; 
    }else if(!empty($arr[2])){
        $error_msg = $arr[2]; 
    }else{
        $logged = "set"; 
    }

}

if(isset($_GET) && isset($_GET['log']) && $_GET['log'] === "del"){

  unset($_SESSION['user']);
  unset($_SESSION['role']);
  unset($_SESSION['cid']);
  unset($_SESSION['filtri_customer']); 
  unset($_SESSION['negozio_filtri']);
  unset($_SESSION['nomeprod_filtri']);
  unset($_SESSION['ordinamento_filtri']);
  unset($_SESSION['nomeprod_filtri']);
  unset($_SESSION['filtri_manager_addpr']);
  unset($_SESSION['nomeprod_filtri_gestisci']);
  unset($_SESSION['filtri_manager_cust']);
  unset($_SESSION['ultima_page_negozio']);

  $logged = null;
}


if(!empty($error_msg)){
?>
 <div class="alert alert-danger text-center" role="alert">
    <p><?php echo $error_msg; ?></p>
  </div>
  <?php 
}


// se l'utente arriva qua con una sessione già aperta:
if(isset($_SESSION['user']) && isset($_SESSION['role'])){
    $logged = "set"; 
    redirect($_SESSION['role'] . "/home.php");    
}

if(!is_null($logged)){

    $_SESSION['user'] = $arr[0];
    $_SESSION['role'] = $arr[1];
    $_SESSION['cid'] = $arr[3];
    redirect($_SESSION['role'] . "/home.php");
}



?>

<?php
if(is_null($logged)){

?>
<body>
    

<div class="container mt-5">
  <div class="border rounded p-4 shadow-sm mx-auto">
    <h3 class="text-center mb-4">Autenticazione</h3>

    <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST" class="form-personalizzata">

        <label for="user-usr" class="col-sm-3 col-form-label">Username</label> <br>
          <input type="text" class="form-control" id="user-usr" name="usr" required>

        <label for="user-psw" class="col-sm-3 col-form-label">Password</label> <br>
        <input type="password" class="form-control" id="user-psw" name="psw" required>

      <div class="text-center mb-3">
        <button type="submit" class="btn btn-primary">Login</button>
      </div>
    </form>

    <div class="text-start">
      <span>Non hai un account?</span>
      <a href="registration.php" class="btn btn-outline-secondary ms-2">Registrati come cliente</a>
    </div>
  </div>
</div>

    
<?php
}

include_once('components/script_bstrp.php'); 
?>
</body>




