<?php 
session_start();
if($_SERVER['REQUEST_METHOD'] == 'GET'){
    $query = "UPDATE users SET isloggedin = FALSE WHERE id = ".$_SESSION['user']['id'];
    session_unset();
    session_destroy();
    header("Location: /rse/index.php");
    exit();
}
?>