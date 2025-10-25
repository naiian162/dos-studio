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
  <title>dos studios.</title>

  <!-- Google Font: Source Sans Pro -->


 <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">


</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  


      <?php include 'sideboard.php'?>
      

 



<!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Info boxes -->
        <div class="row">
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
              <span class="info-box-icon bg-info elevation-1"><i class="fas fa-cog"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Done Customers</span>
                <span class="info-box-number">
                  <?php

                      $query = "SELECT COUNT(queue_id) AS total FROM queue WHERE status = 'Done'";
                      $result = $conn->query($query);
                      if ($result){
                        $row = $result->fetch_assoc();
                        $totalCount = $row['total'];
                        echo $totalCount;
                      }


                       ?>
                  <small></small>
                </span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-thumbs-up"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Queue Customers</span>
                <span class="info-box-number"> <?php

                      $query = "SELECT COUNT(queue_id) AS total FROM queue WHERE status = 'Queue'";
                      $result = $conn->query($query);
                      if ($result){
                        $row = $result->fetch_assoc();
                        $totalCount = $row['total'];
                        echo $totalCount;
                      }


                       ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->

          <!-- fix for small devices only -->
          <div class="clearfix hidden-md-up"></div>

          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Sales Today</span>
                <span class="info-box-number">760</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box mb-3">
              <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Reserved</span>
                <span class="info-box-number"> <?php

                      $query = "SELECT COUNT(queue_id) AS total FROM queue WHERE status = 'Queue'";
                      $result = $conn->query($query);
                      if ($result){
                        $row = $result->fetch_assoc();
                        $totalCount = $row['total'];
                        echo $totalCount;
                      }


                       ?></span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->

        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h5 class="card-title">Monthly Sales Report</h5>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <div class="btn-group">
                    <button type="button" class="btn btn-tool dropdown-toggle" data-toggle="dropdown">
                      <i class="fas fa-wrench"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-right" role="menu">
                      <a href="#" class="dropdown-item">Action</a>
                      <a href="#" class="dropdown-item">Another action</a>
                      <a href="#" class="dropdown-item">Something else here</a>
                      <a class="dropdown-divider"></a>
                      <a href="#" class="dropdown-item">Separated link</a>
                    </div>
                  </div>
                  <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <div class="row">
                  <div class="col-md-8">
                    <p class="text-center">
                      <strong>Sales: 1 Sept, 2024 - 1 Oct, 2024</strong>
                    </p>

                    <div class="chart">
                      <!-- Sales Chart Canvas -->
                      <canvas id="salesChart" height="180" style="height: 180px;"></canvas>
                    </div>
                    <!-- /.chart-responsive -->
                  </div>
                  <!-- /.col -->
                  <div class="col-md-4">
                    <p class="text-center">
                      <strong>Goal Completion</strong>
                    </p>

                    <div class="progress-group">
                      Stocks
                      <span class="float-right"><b>160</b>/200</span>
                      <div class="progress progress-sm">
                        <div class="progress-bar bg-primary" style="width: 80%"></div>
                      </div>
                    </div>
                    <!-- /.progress-group -->

                    <div class="progress-group">
                      Trash Items
                      <span class="float-right"><b>310</b>/420</span>
                      <div class="progress progress-sm">
                        <div class="progress-bar bg-success" style="width: 75%"></div>
                      </div>
                    </div>

                    <!-- /.progress-group -->
                    <div class="progress-group">
                      Total Bookings:
                      <span class="float-right"><b><?php

                      $query = "SELECT COUNT(queue_id) AS total FROM queue WHERE status != 'Cancelled'";
                      $result = $conn->query($query);
                      if ($result){
                        $row = $result->fetch_assoc();
                        $totalCount = $row['total'];
                        echo $totalCount;
                      }


                       ?></b></span>

                    </div>

                    <!-- /.progress-group -->
                    <div class="progress-group">
                      <span class="progress-text">Cancelled Bookings:</span>
                      <span class="float-right"><b><?php

                      $query = "SELECT COUNT(queue_id) AS total FROM queue WHERE status = 'Cancelled'";
                      $result = $conn->query($query);
                      if ($result){
                        $row = $result->fetch_assoc();
                        $totalCount = $row['total'];
                        echo $totalCount;
                      }


                       ?></b></span>

                    </div>

                    
                    <!-- /.progress-group -->
                  </div>
                  <!-- /.col -->
                </div>
                <!-- /.row -->
              </div>
              <!-- ./card-body -->
              <div class="card-footer">
                <div class="row">
                  <div class="col-sm-3 col-6">
                    <div class="description-block border-right">
                      <span class="description-percentage text-success"><i class="fas fa-caret-up"></i> 17%</span>
                      <h5 class="description-header">$35,210.43</h5>
                      <span class="description-text">TOTAL REVENUE</span>
                    </div>
                    <!-- /.description-block -->
                  </div>
                  <!-- /.col -->
                  <div class="col-sm-3 col-6">
                    <div class="description-block border-right">
                      <span class="description-percentage text-warning"><i class="fas fa-caret-left"></i> 0%</span>
                      <h5 class="description-header">$10,390.90</h5>
                      <span class="description-text">TOTAL COST</span>
                    </div>
                    <!-- /.description-block -->
                  </div>
                  <!-- /.col -->
                  <div class="col-sm-3 col-6">
                    <div class="description-block border-right">
                      <span class="description-percentage text-success"><i class="fas fa-caret-up"></i> 20%</span>
                      <h5 class="description-header">$24,813.53</h5>
                      <span class="description-text">TOTAL PROFIT</span>
                    </div>
                    <!-- /.description-block -->
                  </div>
                  <!-- /.col -->
                  <div class="col-sm-3 col-6">
                    <div class="description-block">
                      <span class="description-percentage text-danger"><i class="fas fa-caret-down"></i> 18%</span>
                      <h5 class="description-header">1200</h5>
                      <span class="description-text">GOAL COMPLETIONS</span>
                    </div>
                    <!-- /.description-block -->
                  </div>
                </div>
                <!-- /.row -->
              </div>
              <!-- /.card-footer -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
            <!-- TABLE: LATEST ORDERS -->
            <div class="card">
              <div class="card-header border-transparent">
                <h3 class="card-title">Queue</h3>

                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-tool" data-card-widget="remove">
                    <i class="fas fa-times"></i>
                  </button>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body p-0">
                <div class="table-responsive">
                  <table class="table m-0">
                      <thead>
                          <tr>
                              <th>Queue ID</th>
                              <th>Name</th>
                              <th>Status</th>
                              <th>Action</th>
                          </tr>
                      </thead>
                      <tbody>
                          <?php
                          // Fetch data from the 'queue' table
                          $query = "SELECT queue_id, name, status FROM queue WHERE status != 'Done' AND status != 'Cancelled' AND status != ''";

                          $result = $conn->query($query);

                          while ($row = $result->fetch_assoc()) {
                              echo "<tr>";
                              echo "<td><a href='#' data-toggle='modal' data-target='#detailsModal' data-id='" . htmlspecialchars($row['queue_id']) . "'>OR" . htmlspecialchars($row['queue_id']) . "</a></td>";
                              echo "<td>" . htmlspecialchars($row['name']) . "</td>";

                              // Determine the class for the status badge
                              $badgeClass = '';
                              switch ($row['status']) {
                                  case 'Done':
                                      $badgeClass = 'success';
                                      break;
                                  case 'Queue':
                                      $badgeClass = 'warning';
                                      break;
                                  case 'Cancelled':
                                      $badgeClass = 'danger';
                                      break;
                                  case 'On-Going':
                                      $badgeClass = 'info';
                                      break;
                                  case 'For-Checking':
                                      $badgeClass = 'primary';
                                      break;
                              }

                              echo "<td><span class='badge badge-{$badgeClass}'>" . htmlspecialchars($row['status']) . "</span></td>";
                              echo "<td>";
                              echo "<span class='badge badge-success'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Done'style='color: black;'>Done</a></span> ";
                              echo "<span class='badge badge-warning'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Queue'style='color: black;'>Queue</a></span> ";
                              echo "<span class='badge badge-danger'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Cancelled'style='color: black;'>Cancelled</a></span> ";
                              echo "<span class='badge badge-info'><a href='update_status.php?id=" . $row['queue_id'] . "&status=On-Going'style='color: black;'>On-Going</a></span>";
                              echo "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<span class='badge badge-primary'><a href='update_status.php?id=" . $row['queue_id'] . "&status=For-Checking'style='color: black;'>&nbsp</a></span>";
                              echo "</td>";
                              echo "</tr>";
                          }
                          ?>
                      </tbody>
                  </table>


                </div>
                <!-- /.table-responsive -->
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                <a href="javascript:void(0)" class="btn btn-sm btn-info float-left">Place New Order</a>
                <a href="javascript:void(0)" class="btn btn-sm btn-secondary float-right">View All Orders</a>
              </div>
              <!-- /.card-footer -->
            </div>
            <!-- /.card -->

          
              

           
        
        <!-- /.row -->
     
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar (optional, can be removed if not needed) -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
      <h5>Settings</h5>
      <p>Sidebar content</p>
    </div>
  </aside>
  <!-- /.control-sidebar -->
<!-- Modal Structure -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailsModalLabel">Order Details</h5>
                <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalContent">
                <!-- Content will be loaded dynamically -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#detailsModal').on('show.bs.modal', function(e) {
        var queue_id = $(e.relatedTarget).data('id');

        // AJAX request to fetch modal content
        $.ajax({
            url: 'fetch_modal_data.php', // Separate PHP file to fetch data
            type: 'post',
            data: { queue_id: queue_id },
            success: function(response) {
                $('#modalContent').html(response);
            }
        });
    });
});
</script>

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
<!-- overlayScrollbars -->
<script src="plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="plugins/raphael/raphael.min.js"></script>
<script src="plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="plugins/jquery-mapael/maps/usa_states.min.js"></script>
<!-- ChartJS -->
<script src="plugins/chart.js/Chart.min.js"></script>


<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard2.js"></script>
</body>
</html>


