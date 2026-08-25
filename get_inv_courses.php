<?php
include 'resources/db_config.php';

if (isset($_GET['event_id']) && isset($_GET['customer_id'])) {
    $event_id = intval($_GET['event_id']);
    $customer_id = intval($_GET['customer_id']);
    
    $query = "SELECT course_id, course_title FROM courses WHERE event_id = ? AND customer_id = ?";
    
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("ii", $event_id, $customer_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $courses = [];
        while ($row = $result->fetch_assoc()) {
            $courses[] = $row;
        }
        
        header('Content-Type: application/json');
        echo json_encode($courses);
    } else {
        echo json_encode(["error" => "Failed to prepare statement."]);
    }
} else {
    echo json_encode(["error" => "Instance ID or Customer ID not provided."]);
}
?>