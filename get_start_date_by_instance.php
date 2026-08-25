<?php
include 'resources/db_config.php';

$event_id = intval($_GET['event_id']);

$query = $conn->prepare("SELECT MIN(start_date) AS start_date FROM participants WHERE event_id = ?");
$query->bind_param("i", $event_id);
$query->execute();
$query->bind_result($start_date);
$query->fetch();
$query->close();

echo json_encode(['start_date' => $start_date]);
