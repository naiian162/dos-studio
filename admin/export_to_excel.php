<?php
// Database connection
include 'controls/conn.php'; // Make sure you have your DB connection here

// Query to fetch the transaction data
$result = $conn->query("SELECT dt.quantity, dt.transaction_date, i.product_type 
                        FROM done_transaction dt 
                        JOIN inventory i ON dt.product_id = i.id 
                        ORDER BY dt.transaction_date DESC");

// Set headers to prompt the user to download the file
header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename="Transaction_History.csv"');

// Open the PHP output stream
$output = fopen('php://output', 'w');

// Add the column headers to the CSV
fputcsv($output, ['Product', 'Quantity', 'Date']);

// Fetch data from the result set and write to the CSV
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [$row['product_type'], $row['quantity'], $row['transaction_date']]);
}

// Close the output stream
fclose($output);
exit;
