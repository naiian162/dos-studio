<?php
// Start the session
session_start(); 
include 'controls/conn.php';
// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit;
}


// Optionally, retrieve additional user information from the database
// For example, fetching the user's full name, email, etc.
?>
<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Starter</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

<?php include 'sideboard.php'?>

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-6">

        <!-- transaction history -->
        <div class="card">
    <div class="card-header">
        <h5 class="m-0">Transaction History</h5>
        <!-- Export Button -->
        <form action="export_to_excel.php" method="post">
            <button type="submit" class="btn btn-primary">Export to Excel</button>
        </form>
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT dt.quantity, dt.transaction_date, i.product_type 
                                        FROM done_transaction dt 
                                        JOIN inventory i ON dt.product_id = i.id 
                                        ORDER BY dt.transaction_date DESC");
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td>{$row['product_type']}</td><td>{$row['quantity']}</td><td>{$row['transaction_date']}</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>




</div>
          <!-- /.col-md-6 -->
<div class="col-lg-6">
<div class="col-lg-12">
<div class="card">
            <div class="card-header">
                <h5 class="m-0">Reject Products</h5>
                <!-- Export Button -->
                <form action="export_rejected_products.php" method="post">
                    <button type="submit" class="btn btn-primary">Export to Excel</button>
                </form>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Product Type</th>
                            <th>Deduction Count</th>
                            <th>Reason</th>
                            <th>Deduction Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Fetch deducted products from the `deduct_product` table
                        $query = "SELECT dp.deduction_count, dp.deduction_reason, dp.deduction_date, i.product_type 
                                  FROM deduct dp 
                                  JOIN inventory i ON dp.product_type = i.product_type";
                        $result = $conn->query($query);

                        // Display each record in the table
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['product_type']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['deduction_count']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['deduction_reason']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['deduction_date']) . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
  <div class="col-lg-12">
  <div class="card">
    <div class="card-header">
        <h5 class="m-0">Stocks Transactions</h5>
        <!-- Export Button -->
        <form action="export_stocks_transactions.php" method="post">
            <button type="submit" class="btn btn-primary">Export to Excel</button>
        </form>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Product Type</th>
                    <th>Stocks Added</th>
                    <th>Transaction Date</th>
                    <th>User</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch records from the `stocks` table
                $query = "
                SELECT 
                    stocks.product_type, 
                    stocks.stocks_added, 
                    stocks.transaction_date, 
                    users.username AS user_name 
                FROM stocks 
                INNER JOIN users ON stocks.user = users.id
                ";
                $result = $conn->query($query);

                // Display each record in the table
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['product_type']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['stocks_added']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['transaction_date']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['user_name']) . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</div>

</div>


          </div>
          <!-- /.col-md-6 -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
      <h5>Title</h5>
      <p>Sidebar content</p>
    </div>
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
  <?php include 'footer.php' ?>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
