<?php
include 'controls/conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_type = $_POST['product_type'];
    $stocks_added = $_POST['stocks_added'];
    $transaction_date = date("Y-m-d");
    $user  = $_POST['user'];

    // Insert into the stocks table
    $stmt = $conn->prepare("INSERT INTO stocks (product_type, stocks_added, transaction_date,user) VALUES (?, ?, ?,?)");
    $stmt->bind_param("sisi", $product_type, $stocks_added, $transaction_date,$user);
    $stmt->execute();

    // Update the stock count in the inventory table
    $update_stmt = $conn->prepare("UPDATE inventory SET stock_count = stock_count + ? WHERE product_type = ?");
    $update_stmt->bind_param("is", $stocks_added, $product_type);
    $update_stmt->execute();

    if ($stmt && $update_stmt) {
        echo '<script>history.back();</script>';
    } else {
        echo "<script>alert('Error adding stock'); window.location.href='inventory.php';</script>";
    }

    $stmt->close();
    $update_stmt->close();
    $conn->close();
}
?>
