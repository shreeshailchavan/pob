<?php
session_start();
require_once('../models/connect.php');

function validate_user($username,$password){
    global $connection;
    if(!$connection){
        echo "Something went wrong";
        exit();
    }
    
    $result = mysqli_execute_query($connection,"SELECT *FROM users WHERE username = ? AND password = ?",[$username,$password]);
    if($result){
        $user = mysqli_fetch_array($result,MYSQLI_ASSOC);
        $_SESSION["isLoggedIn"] = TRUE;
        $_SESSION["user"] = $user;
        mysqli_execute_query($connection,"UPDATE users SET isloggedin = ? WHERE username = ? ",[TRUE,$username]);
        header('Location: /rse/src/dashboard.php');
        exit();
    }
    else{
        $_SESSION['error'] = "Invalid credentials";
        header("Location: /rse/index.php",urldecode($_SESSION['error']));
    }

}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = $_POST['password'];
    validate_user($username,$password);
}

?>
<!-- principal -->
 <!-- coe -->
  <!-- hod -->