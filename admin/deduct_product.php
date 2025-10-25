<?php
include 'controls/conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_type = $_POST['product_type'];
    $deduction_count = $_POST['deduction_count'];
    $deduction_reason = $_POST['deduction_reason'];

    // Check if enough stock is available
    $check_stock_query = $conn->prepare("SELECT stock_count FROM inventory WHERE product_type = ?");
    $check_stock_query->bind_param("s", $product_type);
    $check_stock_query->execute();
    $check_stock_result = $check_stock_query->get_result();
    $row = $check_stock_result->fetch_assoc();

    if ($row && $row['stock_count'] >= $deduction_count) {
        // Insert into the deduct table
        $stmt = $conn->prepare("INSERT INTO deduct (product_type, deduction_count, deduction_reason) VALUES (?, ?, ?)");
        $stmt->bind_param("sis", $product_type, $deduction_count, $deduction_reason);
        $stmt->execute();

        // Update the stock count in the inventory table
        $update_stmt = $conn->prepare("UPDATE inventory SET stock_count = stock_count - ? WHERE product_type = ?");
        $update_stmt->bind_param("is", $deduction_count, $product_type);
        $update_stmt->execute();

        echo '<script>history.back();</script>';
    } else {
        echo "<script>alert('Insufficient stock to deduct'); window.location.href='inventory.php';</script>";
    }

    $stmt->close();
    $update_stmt->close();
    $conn->close();
}
?>
