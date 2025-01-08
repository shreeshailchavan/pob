<?php 
require_once("../models/connect.php");

function add_institute($code,$name){
    global $connection;
    $fetch = "SELECT *FROM institutes WHERE code = {$code}";
    if(mysqli_num_rows(mysqli_execute_query($connection,$fetch)) > 0){
        $_SESSION['message'] = "Error ! Cant create entry,Institute already exists";
        header("Location: /rse/src/institutes.php");
        exit;
    }else{
    $query = "INSERT INTO institutes VALUES(?,?,?)";
    $res = mysqli_execute_query($connection,$query,[NULL,$code,$name]);
    if(!$res){
        $_SESSION['message'] = "Error ! Cant create entry";
        header("Location: /rse/src/institutes.php");
        exit;
    }else{
        $_SESSION['message'] = "Success ! Institute added successfully";
        header("Location: /rse/src/institutes.php");
        exit;
    }
}

}

function delete_institute($id){
    global $connection;
    $query = "DELETE FROM institutes WHERE id = ?";
    $res  = mysqli_execute_query($connection,$query,[$id]);
    header("Location: /rse/src/institutes.php");
    exit();
}

function put_institute($code,$name,$id){
    global $connection;
    $query = "UPDATE institutes SET code = ?,name = ? WHERE id = ?";
    $res = mysqli_execute_query($connection,$query,[$code,$name,$id]);
    header("Location: /rse/src/institutes.php");
    exit();

}

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['id'])){
    $code = $_POST['code'];
    $name = $_POST['name'];
    $id = $_GET['id'];
    put_institute($code,$name,$id);
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $code = $_POST['code'];
    $name = $_POST['name'];
    add_institute($code,$name);
}

if($_SERVER['REQUEST_METHOD'] == 'GET' && isset($_GET['id'])){
    $id = $_GET['id'];
    delete_institute($id);
}
?>