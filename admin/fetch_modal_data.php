<?php
include 'controls/conn.php'; // Include your database connection file

if (isset($_POST['queue_id'])) {
    $queue_id = $_POST['queue_id'];
    
    $stmt = $conn->prepare("SELECT total_price, package_list, receipt_img_location, studio, booking_date, booking_time FROM sales WHERE queue_id = ?");
    $stmt->bind_param("i", $queue_id);
    $stmt->execute();
    $stmt->bind_result($total_price, $package_list, $receipt_img_location, $studio, $booking_date, $booking_time);
    $stmt->fetch();
    $stmt->close();

    // Map booking_time to human-readable format
    $booking_equivalents = [
        1 => '10:00am - 11:30am',
        2 => '11:30am - 1:00pm',
        3 => '1:00pm - 2:30pm',
        4 => '2:30pm - 4:00pm',
        5 => '4:00pm - 5:30pm',
        6 => '5:30pm - 7:00pm'
    ];

    $booking_time_display = isset($booking_equivalents[$booking_time]) ? $booking_equivalents[$booking_time] : 'Unknown Time';

    // Format package list by replacing '|' with ', '
    $formatted_package_list = str_replace('|', ', ', $package_list);

    // Format studio display
    $studio_display = $studio == 1 ? 'Studio 1' : ($studio == 2 ? 'Studio 2' : 'Unknown Studio');

    // Output HTML content
    echo "<p><strong>Total Price:</strong> $total_price</p>";
    echo "<p><strong>Package List:</strong> $formatted_package_list</p>";
    echo "<p><strong>Image:</strong><br>";
    if (!empty($receipt_img_location)&&!is_null($receipt_img_location)) {
        $display_path = str_replace('admin/', '', $receipt_img_location);
        echo "<img src='$display_path' alt='Receipt Image' style='max-width: 100%; height: auto;'>";
    } else {
        echo "No image available.";
    }
    echo "</p>";
    echo "<p><strong>Studio:</strong> $studio_display</p>";
    echo "<p><strong>Booking Date:</strong> $booking_date</p>";
    echo "<p><strong>Booking Time:</strong> $booking_time_display</p>";
}

$conn->close();
?>
