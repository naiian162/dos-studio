<?php
include 'controls/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $equipment_name = $_POST['equipment_name'];
    $equipment_type = $_POST['equipment_type'];
    $estimated_lifespan = (int)$_POST['estimated_lifespan'];

    // Check if the equipment name already exists in the maintenance table
    $check_stmt = $conn->prepare("SELECT COUNT(*) FROM maintenance WHERE equipment_name = ?");
    $check_stmt->bind_param("s", $equipment_name);
    $check_stmt->execute();
    $check_stmt->bind_result($count);
    $check_stmt->fetch();
    $check_stmt->close();

    if ($count > 0) {
        // If the equipment name already exists, show an error message
        echo "<script>alert('Equipment name already exists.'); window.location.href='add_maintenance.php';</script>";
    } else {
        // Calculate the maintenance due date by adding the estimated lifespan (in months) to the current date
        $current_date = new DateTime();  // Get the current date
        $current_date->add(new DateInterval("P{$estimated_lifespan}M"));  // Add the lifespan in months
        $maintenance_due_date = $current_date->format('Y-m-d');  // Format the date to MySQL date format (YYYY-MM-DD)

        // Insert into the maintenance table
        $stmt = $conn->prepare("INSERT INTO maintenance (equipment_name, equipment_type, estimated_lifespan, maintenance_due_date) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $equipment_name, $equipment_type, $estimated_lifespan, $maintenance_due_date);

        if ($stmt->execute()) {
            echo '<script>history.back();</script>';
        } else {
            echo "Error: " . $conn->error;
        }

        $stmt->close();
    }

    $conn->close();
}
?>

