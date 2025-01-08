<?php
require_once('../models/connect.php');

if (isset($_GET['department'])) {
    $department = $_GET['department'];
    
    $sql = "SELECT * FROM courses WHERE program_code = ?";
    $stmt = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($stmt, "i", $department);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $courses = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $courses[] = $row;
    }

    echo json_encode($courses);
}
?>