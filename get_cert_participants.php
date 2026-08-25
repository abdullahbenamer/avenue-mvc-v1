<?php
include 'resources/db_config.php';

$event_id = $_GET['event_id'];
$customer_id = $_GET['customer_id'];
$course_id = $_GET['course_id'];

// Fetch participants related to the selected course, customer, and instance
$query = "SELECT qp.part_id, qp.full_name 
          FROM participants qp
          WHERE qp.event_id = ? AND qp.customer_id = ? AND qp.course_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("iii", $event_id, $customer_id, $course_id);
$stmt->execute();
$result = $stmt->get_result();

$participants = [];
while ($row = $result->fetch_assoc()) {
   $participants[] = $row;
}

echo json_encode($participants);
?>
