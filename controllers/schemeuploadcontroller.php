<?php
require_once('../models/connect.php');

function addScheme($rows){
    global $connection;
    if(!$connection){
        echo "Something went wrong";
        exit();
    }

    $values = [];
    foreach ($rows as $row) {
        $values[] = "('{$row['path']}', '{$row['program_code']}', '{$row['course_code']}', '{$row['course_name']}','{$row['term']}', '{$row['internal_external']}')";
    }

    $sql = "INSERT INTO courses (path, program_code, course_code, term, course_name, internal_external) VALUES " . implode(", ", $values);
    
    if (mysqli_query($connection, $sql)) {
        echo "Row inserted successfully!<br>";
        header('Location: /rse/src/schemeupload.php');

    } else {
        echo "Error: " . mysqli_error($connection) . "<br>";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $rowcount = $_POST['count_of_rows'];
    $rows = [];

    for ($i = 1; $i <= $rowcount; $i++) {
        $path = $_POST["path$i"];
        $programCode = $_POST["programcode$i"];
        $courseCode = $_POST["coursecode$i"];
        $courseName = $_POST["coursename$i"];
        $term = $_POST["term$i"];
        $internalExternal = $_POST["internalexternal$i"];

        $rows[] = [
            'path' => $path,
            'program_code' => $programCode,
            'course_code' => $courseCode,
            'course_name' => $courseName,
            'term' => $term,
            'internal_external' => $internalExternal
        ];
    }

    print_r($rows);
    addScheme($rows);
}
?>