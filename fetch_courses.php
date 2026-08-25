<?php
include 'resources/db_config.php';

if (isset($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];

    $query = "SELECT course_id, course_title FROM quotations WHERE customer_id = '$customer_id'";
    $result = mysqli_query($conn, $query);

    $courses = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $courses[] = $row;
    }

    foreach ($courses as $course) {
        echo "<option value='" . $course['course_id'] . "'>" . $course['course_title'] . "</option>";
    }
}
?>
