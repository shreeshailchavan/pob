<?php
require_once('../models/connect.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $programCode = intval($_POST['programcode']);
    $courseCode = $_POST['courseCode'];
    $courseName = $_POST['courseName'];
    $term = intval($_POST['term']);
    $internalExternal = intval($_POST['internalExternal']);


    $sql = "UPDATE courses SET 
                course_name = ?, 
                term = ?, 
                internal_external = ? 
            WHERE course_code = ? AND program_code = ?";

    if ($stmt = $connection->prepare($sql)) {
        $stmt->bind_param('siisi', $courseName, $term, $internalExternal, $courseCode, $programCode);

        if ($stmt->execute()) {
            header('Location: ../src/schemeeditdelete.php');
            // echo "Record updated successfully!";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Error: " . $connection->error;
    }
}
?>