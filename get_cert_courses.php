<?php
include 'resources/db_config.php';

$event_id = $_GET['event_id'];
$customer_id = $_GET['customer_id'];

// Fetch courses related to the selected instance and customer
$query = "SELECT DISTINCT c.course_id, c.course_title
          FROM participants qp
          JOIN courses c ON c.course_id = qp.course_id
          WHERE qp.event_id = ? AND qp.customer_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $event_id, $customer_id);
$stmt->execute();
$result = $stmt->get_result();

$courses = [];
while ($row = $result->fetch_assoc()) {
    $courses[] = $row;
}

echo json_encode($courses);
?>
