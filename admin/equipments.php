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
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Equipments</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

<?php include 'sideboard.php' ?>

    <!-- Main content -->
    <div class="content-wrapper">
      <div class="container-fluid">
        <div class="row">
          <!-- Add Equipment Form -->
          <div class="col-lg-6">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Add Equipment</h3>
              </div>
              <div class="card-body">
                <form action="add_maintenance.php" method="POST">
                  <div class="form-group">
                    <label for="equipment_name">Equipment Name:</label>
                    <input type="text" id="equipment_name" name="equipment_name" class="form-control" required>
                  </div>

                  <div class="form-group">
                    <label for="equipment_type">Type of Equipment:</label>
                    <select id="equipment_type" name="equipment_type" class="form-control" required>
                        <option value="consumable">Consumable</option>
                        <option value="machine">Machine</option>
                        <option value="peripherals">Peripherals</option>
                        <option value="lights">Lights</option>
                    </select>
                  </div>

                  <div class="form-group">
                    <label for="estimated_lifespan">Estimated Lifespan (Months):</label>
                    <input type="number" id="estimated_lifespan" name="estimated_lifespan" class="form-control" required>
                  </div>

                  <button type="submit" class="btn btn-primary">Add Equipment</button>
                </form>
              </div>
            </div>
          </div>

          <!-- Equipment List Table -->
          <div class="col-lg-6">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Maintenance Due Date</h3>
              </div>
              <div class="card-body">
                <?php
                $query = "SELECT equipment_name, equipment_type, estimated_lifespan, maintenance_due_date FROM maintenance";
                $result = $conn->query($query);
                ?>

                <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th>Equipment Name</th>
                        <th>Type of Equipment</th>
                        <th>Estimated Lifespan (Months)</th>
                        <th>Maintenance Due Date</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                      <tr>
                        <td><?php echo htmlspecialchars($row['equipment_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['equipment_type']); ?></td>
                        <td><?php echo htmlspecialchars($row['estimated_lifespan']); ?></td>
                        <td><?php echo htmlspecialchars($row['maintenance_due_date']); ?></td>
                      </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>

                <?php
                $result->close();
                $conn->close();
                ?>
              </div>
            </div>
          </div>
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div><!-- /.content-wrapper -->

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
