<?php
ini_set("display_errors", "On"); 
ini_set("error_reporting", E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include_once("../lib/functions.php");
check_login();
include_once("../lib/query_functions.php");

include_once("../components/head.php"); 

echo "<body>";

include_once("../components/navbar_manager.php");
?>





<?php
include_once("../components/script_bstrp.php");
?>
</body>
</html>