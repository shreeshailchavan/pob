<?php 
require_once('../models/connect.php');

function create_staff($body){
    global $connection;
$fetch = "SELECT *FROM staff WHERE firstname = ? AND middlename = ? AND lastname = ? AND mobileno = ? AND adharno = ? AND panno = ?";
$res = mysqli_execute_query($connection,$fetch,[$body[1],$body[2],$body[3],$body[11],$body[13],$body[14]]);
if(mysqli_num_rows($res) > 0){
    $_SESSION['error'] = "Staff already exists";
    header("Location: /rse/src/addstaff.php");
    exit();
}else{
$query = "INSERT INTO staff VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
$res = mysqli_execute_query($connection,$query,$body);
print_r($res);
if($res){
    $_SESSION['success'] = "Success";
    header("Location: /rse/src/addstaff.php");
    exit();
}
else{
    $_SESSION['error'] = "Something went wrong";
    header("Location: /rse/src/addstaff.php");
    exit();
}
}
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $body = [
    NULL,
    $_POST['firstname'],
    $_POST['middlename'],
    $_POST['lastname'],
    $_POST['designation'],
    $_POST['department'],
    $_POST['institutecode'],
    $_POST['institutename'],
    $_POST['bankaccountno'],
    $_POST['bankname'],
    $_POST['bankifsc'],
    $_POST['mobileno'],
    $_POST['email'],
    $_POST['adharno'],
    $_POST['panno'],
    ];
    create_staff($body);
}
?>