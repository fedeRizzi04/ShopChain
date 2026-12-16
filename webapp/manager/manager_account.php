<?php
// ini_set("display_errors", "On"); 
// ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error_msg = "";
$success_msg = "";

include_once("../lib/query_functions.php"); 
check_login(); 


include_once("../components/head.php");
include_once("../components/navbar_manager.php"); 


echo "<body>";




if(isset($_POST, $_POST['cambia_password'])){

    
    $usr = $_SESSION['user'];
    $psw = $_POST['oldpsw'];
    $arr = login($usr, $psw); 
    if(is_null($arr[0]) || is_null($arr[1])){
        $error_msg = "Password errata, ripetere la procedura"; 
    }else if(!empty($arr[2])){
        $error_msg = $arr[2]; 
    }else{
        $success_msg = "loggato"; 
    }

    if(!empty($error_msg)){
        ?>
        <div class="container">
            <div class="alert alert-danger text-center mt-2" role="alert">
                <p><?php echo htmlspecialchars($error_msg); ?></p>
            </div>
        </div>
        <?php
    }

    if(!empty($success_msg)){
        $res = cambia_password($_SESSION['user'], $_POST['newpsw']); 

        if($res){
            ?>
        <div class="container">
            <div class="alert alert-success text-center mt-2" role="alert">
                <p>Password modificata correttamente</p>
            </div>
        </div>
        <?php
        }
    }


}

?>

<div class="container mt-3">

    <?php include_once("../components/card_cp.php"); ?>

</div>


<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>