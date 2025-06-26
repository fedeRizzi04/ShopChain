<?php
ini_set ("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

session_start(); 
$logged = null;
$registration = null;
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


if(!empty($error_msg)){
?>
 <div class="alert alert-danger" role="alert">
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
    redirect($_SESSION['role'] . "/home.php");
}



?>

<?php
if(is_null($logged) && is_null($registration)){

?>
<body>
    

<div class="container mt-5 border text-center">
      <h3 class="text-center">Autenticazione</h3>
        </br>
      <form action="<?php echo $_SERVER['PHP_SELF'];?>" method="POST">
        <!-- user -->
        <div class="row mb-3">
          <label for="user-usr" class="col-sm-2 col-form-label">Username</label>
          <div class="col-sm-10">
            <input type="text" class="form-control" id="user-usr" name="usr">
          </div>
        </div>
        <!-- password -->
        <div class="row mb-3">
          <label for="user-psw" class="col-sm-2 col-form-label">Password</label>
          <div class="col-sm-10">
            <input type="password" class="form-control" id="user-psw" name="psw">
          </div>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
      </form>
    </div>

<?php
}
?>

</body>

<?php
include_once('components/script_bstrp.php'); 
?>


