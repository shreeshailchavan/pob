<?php
header('Content-Type: application/json');
require_once('../models/connect.php');

global $connection;
    if(!$connection){
        echo "Something went wrong";
        exit();
    }

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (isset($data['programCode']) && isset($data['courseCode'])) {
        $programCode = intval($data['programCode']);
        $courseCode = $data['courseCode'];

        $sql = "DELETE FROM courses WHERE program_code = ? AND course_code = ?";
        $stmt = $connection->prepare($sql);
        $stmt->bind_param("is", $programCode, $courseCode);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to delete record']);
            echo("Failed to delete");
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid input']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
// $connection->close();
?>