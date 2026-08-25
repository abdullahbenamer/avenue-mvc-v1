<?php
include 'resources/db_config.php';

if (isset($_GET['event_id'])) {
    $event_id = intval($_GET['event_id']); // Ensure it's an integer

    // Adjusted query: Join 'training_event' with 'participants' and 'customers' to fetch related customers
    $query = "
        SELECT c.customer_id, c.cust_name 
        FROM participants qp
        JOIN customers c ON qp.customer_id = c.customer_id
        WHERE qp.event_id = ?";

    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("i", $event_id); // Bind the parameter
        if ($stmt->execute()) { // Execute the statement
            $result = $stmt->get_result();
            $customers = [];
            while ($row = $result->fetch_assoc()) {
                $customers[] = $row; // Fetch all customers
            }
            header('Content-Type: application/json');
            echo json_encode($customers); // Return JSON response
        } else {
            echo json_encode(["error" => "Query execution failed: " . $stmt->error]); // Return error if execution fails
        }
        $stmt->close(); // Close the statement
    } else {
        echo json_encode(["error" => "Failed to prepare statement: " . $conn->error]); // Return error if preparation fails
    }
} else {
    echo json_encode(["error" => "Instance ID not provided."]); // Return error if event_id is not set
}
?>
