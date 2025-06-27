<?php
ini_set ("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/functions.php");
check_login();

include_once("../components/head.php"); 

?>
<body>
    
<?php
include_once("../components/navbar_customer.php");

?>
<div class="container mt-3"> 

<?php
include_once("../components/form_products.php");
?>

</div>



<?php
include_once("../components/script_bstrp.php");
?>
</body>