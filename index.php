<?php
require_once('./src/components/includes.php');
?>
<?php
if(!isset($_SESSION['isLoggedIn'])){
    require_once('./src/components/login.php');
}
else{
    header("Location: http://www.localhost/rse/dashboard.php");
}
?>
<?php
require_once('./src/components/footer.php');
?>
