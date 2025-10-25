<?php
include 'admin/controls/conn.php';

if (isset($_POST['date'])) {
    $date = $_POST['date'];
    
    // Initialize arrays to hold unavailable options
    $unavailable_times = [];
    $unavailable_studios = [];

    // Check unavailable time slots
    $timeQuery = $conn->prepare("SELECT booking_time, COUNT(*) as count FROM sales WHERE booking_date = ? GROUP BY booking_time HAVING count >= 2");
    $timeQuery->bind_param("s", $date);
    $timeQuery->execute();
    $timeResult = $timeQuery->get_result();

    while ($row = $timeResult->fetch_assoc()) {
        $unavailable_times[] = (int)$row['booking_time'];
    }

    // Check unavailable studios
    $studioQuery = $conn->prepare("SELECT studio FROM sales WHERE booking_date = ?");
    $studioQuery->bind_param("s", $date);
    $studioQuery->execute();
    $studioResult = $studioQuery->get_result();

    while ($row = $studioResult->fetch_assoc()) {
        $unavailable_studios[] = (int)$row['studio'];
    }

    // Send response back as JSON
    echo json_encode([
        'unavailable_times' => $unavailable_times,
        'unavailable_studios' => $unavailable_studios
    ]);
}
?>
