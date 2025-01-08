<?php 
require_once('../models/connect.php');

function add_rate($examtype,$rate){
    global $connection;
    $fetch = "SELECT *FROM billingrate WHERE examtype = ?";
    $res = mysqli_execute_query($connection,$fetch,[$examtype]);
    if($res->num_rows > 0){
        $_SESSION['message'] = "error";
        header("Location: ../../../../rse/src/billingrate.php");
        exit();
    }
    $query = "INSERT INTO billingrate VALUES (?,?,?)";
    $res = mysqli_execute_query($connection,$query,[NULL,$examtype,$rate]);
    $_SESSION['message'] = $res?"success":"error";
    header("Location: ../../../../rse/src/billingrate.php");
    exit();
}

function delete_rate($id){
    global $connection;
    $query = "DELETE FROM billingrate WHERE id = ?";
    $res  = mysqli_execute_query($connection,$query,[$id]);
    header("Location: /rse/src/billingrate.php");
    exit();
}

function put_rate($examtype,$rate,$id){
    global $connection;
    $query = "UPDATE billingrate SET examtype = ?,rate = ? WHERE id = ?";
    $res = mysqli_execute_query($connection,$query,[$examtype,$rate,$id]);
    header("Location: /rse/src/billingrate.php");
    exit();

}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['id'])){
    $examtype = $_POST['examtype'];
    $rate = $_POST['rate'];
    $id = $_GET['id'];
    put_rate($examtype,$rate,$id);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $examtype = $_POST['examtype'];
    $rate = $_POST['rate'];
    add_rate($examtype,$rate);
}

if($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])){
    $id = $_GET['id'];
    delete_rate($id);
}


?>