<?php
// Include your database connection file
include 'controls/conn.php';

// Check if both 'id' and 'status' are passed in the URL
if (isset($_GET['id']) && isset($_GET['status'])) {
    $queue_id = intval($_GET['id']);  // Convert id to integer for security
    $status = $_GET['status'];

    // Ensure that the status is a valid option (to prevent malicious changes)
    $valid_statuses = ['Done', 'Queue', 'Cancelled', 'On-Going','For-Checking'];
    if (in_array($status, $valid_statuses)) {
        // Prepare the update query
        $stmt = $conn->prepare("UPDATE queue SET status = ? WHERE queue_id = ?");
        $stmt->bind_param("si", $status, $queue_id);

        // Execute the query and check if successful
        if ($stmt->execute()) {
            // Redirect back to the original page after the update
            echo '<script>history.back();</script>';

            exit;
        } else {
            echo "Error updating record: " . $conn->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "Invalid status.";
    }
} else {
    echo "Invalid request.";
}

// Close the database connection
$conn->close();
?>
