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

// Fetch available packages from the database
$packageQuery = $conn->query("SELECT id, package_name FROM packages");

// Handle form submission and insert data into package_products
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $package_id = $_POST['package_id'];
    $product_id = $_POST['product_id'];
    $quantity_needed = $_POST['quantity_needed'];

    // Insert into package_products table
    $stmt = $conn->prepare("INSERT INTO package_products (package_id, product_id, quantity_needed) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $package_id, $product_id, $quantity_needed);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Product added to package successfully!');</script>";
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
  <title>Inventory</title>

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
      <!-- Add Product Form -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Add Product</h5> <br>
            <form action="add_product.php" method="POST">
              <div class="form-group">
                <label for="product_type">Product Type</label>
                <input type="text" class="form-control" id="product_type" name="product_type" required>
              </div>
              <div class="form-group">
                <label for="description">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
              </div>
              <div class="form-group">
                <label for="stock_count">Initial Stock Count</label>
                <input type="number" class="form-control" id="stock_count" name="stock_count" required>
              </div>
              <button type="submit" class="btn btn-primary">Add Product</button>
            </form>
          </div>
        </div>
      </div>

      <!-- Product List Section -->
      <div class="col-lg-6">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Product List</h5>
            <?php
            // Fetch products from the 'inventory' table
            $result = $conn->query("SELECT * FROM inventory");
            if ($result->num_rows > 0) {
              echo "<table class='table'>";
              echo "<thead><tr><th>Product Type</th><th>Stock Count</th></tr></thead>";
              echo "<tbody>";
              while ($row = $result->fetch_assoc()) {
                echo "<tr><td>{$row['product_type']}</td><td>{$row['stock_count']}</td></tr>";
              }
              echo "</tbody></table>";
            } else {
              echo "<p>No products found in inventory.</p>";
            }
            ?>
          </div>
        </div>
      </div>

      <!-- Deduct Damaged Products Form -->
<div class="col-lg-6">
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">File Deduction</h5>
      <form action="deduct_product.php" method="POST">
        <div class="form-group"> <br>
          <label for="product_type">Product Type</label>
          <select class="form-control" id="product_type" name="product_type" required>
            <option value="">Select Product</option>
            <?php
            // Fetch products from the inventory table
            $result = $conn->query("SELECT product_type FROM inventory");
            while ($row = $result->fetch_assoc()) {
              echo "<option value='" . $row['product_type'] . "'>" . $row['product_type'] . "</option>";
            }
            ?>
          </select>
        </div>
        <div class="form-group">
          <label for="deduction_count">Deduction Count</label>
          <input type="number" class="form-control" id="deduction_count" name="deduction_count" min="1" required>
        </div>
        <div class="form-group">
          <label for="deduction_reason">Reason</label>
          <input type="text" class="form-control" id="deduction_reason" name="deduction_reason" required>
        </div>
        <button type="submit" class="btn btn-danger">Deduct</button>
      </form>
    </div>
  </div>
  <!-- <div class="card">
            <div class="card-header">
              <h5>Select Package and Add Products</h5>
            </div>
            <div class="card-body">
              <form action="package_products.php" method="POST">
                <div class="form-group">
                  <label for="package_id">Select Package</label>
                  <select name="package_id" id="package_id" class="form-control" required>
                    <?php while ($package = $packageQuery->fetch_assoc()) { ?>
                      <option value="<?= $package['id'] ?>"><?= $package['package_name'] ?></option>
                    <?php } ?>
                  </select>
                </div>

                
                <div class="form-group">
                  <label for="product_id">Select Product</label>
                  <select name="product_id" id="product_id" class="form-control" required>
                    
                  </select>
                </div>

                <div class="form-group">
                  <label for="quantity_needed">Quantity Needed</label>
                  <input type="number" name="quantity_needed" id="quantity_needed" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Add Product</button>
              </form>
            </div>
          </div> -->
</div>


      <!-- Add Stocks Form -->
  <div class="col-lg-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Add Stocks</h5>
        <form action="add_stock.php" method="POST">
          <div class="form-group">
            <br>
            <label for="product_type">Product Type</label>
            <select class="form-control" id="product_type" name="product_type" required>
              <option value="">Select Product</option>
              <?php
              // Fetch products from the inventory table
              $result = $conn->query("SELECT product_type FROM inventory");
              while ($row = $result->fetch_assoc()) {
                echo "<option value='" . $row['product_type'] . "'>" . $row['product_type'] . "</option>";
              }
              $user = $_SESSION['user_id'];
              ?>
            </select>
          </div>
          <div class="form-group">
            <label for="stocks_added">Stock Count to Add</label>
            <input type="number" class="form-control" id="user" name="user" min="1" value = "<?php echo $user; ?>" hidden>
            <input type="number" class="form-control" id="stocks_added" name="stocks_added" min="1" required>
          </div>
          <button type="submit" class="btn btn-success">Add Stock</button>
        </form>
      </div>
    </div>
    <div class="card">
    <div class="card-header">
        <h5 class="m-0">Done Transaction</h5>
    </div>
    <div class="card-body">
        <form action="done_transaction.php" method="POST">
            <div class="form-group">
                <label for="product_id">Select Product</label>
                <select name="product_id" id="product_id" class="form-control" required>
                    <?php
                    // Fetch product types for the dropdown
                    $productQuery = $conn->query("SELECT id, product_type FROM inventory");
                    while ($product = $productQuery->fetch_assoc()) {
                        echo "<option value='{$product['id']}'>{$product['product_type']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="quantity">Quantity to Deduct</label>
                <input type="number" name="quantity" id="quantity" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
  </div>

  <div class="col-lg-6 offset-lg-6">
  
</div>

</div>
<div class="col-lg-6">

          </div>
              






    </div>
  </div>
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
  <!-- jQuery to fetch products based on selected package -->
  <script>
    $(document).ready(function() {
      // When package is selected
      $('#package_id').change(function() {
        var packageId = $(this).val();
        
        // Make AJAX request to fetch products for selected package
        $.ajax({
          url: 'fetch_products.php',
          type: 'POST',
          data: { package_id: packageId },
          success: function(data) {
            $('#product_id').html(data);
          }
        });
      });
    });
  </script>
</body>
</html>
