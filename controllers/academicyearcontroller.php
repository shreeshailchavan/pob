<?php
require_once('../models/connect.php');

function create_academic_year($year,$semester){
    global $connection;
$query = [
    "CREATE TABLE IF NOT EXISTS staff(
    id INT AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    middlename VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    designation VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    institutecode VARCHAR(100)  NOT NULL,
    institutename VARCHAR(200) NOT NULL,
    bankaccountno VARCHAR(100) NOT NULL,
    bankname VARCHAR(100) NOT NULL,
    bankifsc VARCHAR(100) NOT NULL,
    mobileno VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    adharno VARCHAR(100) NOT NULL,
    panno VARCHAR(100) NOT NULL
    )",
    "CREATE TABLE IF NOT EXISTS it_{$semester}_{$year} (
    id INT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50),
    year VARCHAR(4)
    )",
    "CREATE TABLE IF NOT EXISTS ece_{$semester}_{$year}(
    id INT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    year VARCHAR(4) NOT NULL)",
    "CREATE TABLE IF NOT EXISTS ee_{$semester}_{$year}(
    id INT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    year VARCHAR(4) NOT NULL);",
    "CREATE TABLE IF NOT EXISTS mech_{$semester}_{$year}(
    id INT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    year VARCHAR(4) NOT NULL);",
    "CREATE TABLE IF NOT EXISTS civil_{$semester}_{$year}(
    id INT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    year VARCHAR(4) NOT NULL);",
    "CREATE TABLE IF NOT EXISTS sugar_{$semester}_{$year}(
    id INT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    year VARCHAR(4) NOT NULL);",
    "CREATE TABLE IF NOT EXISTS industrial_{$semester}_{$year}(
    id INT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    year VARCHAR(4) NOT NULL);",
    "CREATE TABLE IF NOT EXISTS meta_{$semester}_{$year}(
    id INT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    year VARCHAR(4) NOT NULL);",
];


$isCreated = 0;
foreach($query as $q){
    $res = mysqli_query($connection,$q);
    if($res)
        $isCreated+=1;
}
$_SESSION['message'] = $isCreated > 0 ? "success" : "error";
header("Location: ../src/dashboard.php");

}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $year = $_POST['year'];
    $semester = $_POST['semester'];
    create_academic_year($year,$semester);
}
?>