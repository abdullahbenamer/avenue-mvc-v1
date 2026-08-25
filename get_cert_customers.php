<?php
include 'resources/db_config.php';

$event_id = $_GET['event_id'];

// Fetch customer related to the selected instance
$query = "SELECT DISTINCT c.customer_id, c.cust_name
          FROM training_event qi
          JOIN customers c ON c.customer_id = qi.customer_id
          WHERE qi.event_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $event_id);
$stmt->execute();
$result = $stmt->get_result();

$customers = [];
while ($row = $result->fetch_assoc()) {
    $customers[] = $row;
}

echo json_encode($customers);
?>
