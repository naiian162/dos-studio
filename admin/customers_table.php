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
 <!-- DataTables -->
 <link rel="stylesheet" href="../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">

</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">




      <?php include 'sideboard.php'?>
      

 



<!-- Main content -->
<section class="content">
      <div class="container-fluid">



            <!-- TABLE: LATEST ORDERS -->
            <div class="card">
              <div class="card-header border-transparent">
                <h3 class="card-title">Done</h3>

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
                          $query = "SELECT queue_id, name, status FROM queue where status = 'For-Checking' ";
                          $result = $conn->query($query);
                          if ($result && $result->num_rows > 0){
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
                              }

                              echo "<td><span class='badge badge-primary'>" . htmlspecialchars($row['status']) . "</span></td>";
                              echo "<td>";
                              echo "<span class='badge badge-success'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Done'style='color: black;'>Done</a></span> ";
                              echo "<span class='badge badge-warning'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Queue'style='color: black;'>Queue</a></span> ";
                              echo "<span class='badge badge-danger'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Cancelled'style='color: black;'>Cancelled</a></span> ";
                              echo "<span class='badge badge-info'><a href='update_status.php?id=" . $row['queue_id'] . "&status=On-Going'style='color: black;'>On-Going</a></span>";
                              echo "</td>";
                              echo "</tr>";
                          }
                        }
                          else{
                            echo "<td>No Data</td>";
                          }
                          ?>
                      </tbody>
                  </table>


                </div>
                <!-- /.table-responsive -->
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                
                
              </div>
              <!-- /.card-footer -->
            </div>    
    </section>
    <!-- Done table --> 
    <section class="content">
      <div class="container-fluid">



            <!-- TABLE: LATEST ORDERS -->
            <div class="card">
              <div class="card-header border-transparent">
                <h3 class="card-title">Done</h3>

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
                          $query = "SELECT queue_id, name, status FROM queue where status = 'Done' ";
                          $result = $conn->query($query);
                          if ($result && $result->num_rows > 0){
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
                              }

                              echo "<td><span class='badge badge-{$badgeClass}'>" . htmlspecialchars($row['status']) . "</span></td>";
                              echo "<td>";
                              echo "<span class='badge badge-success'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Done'style='color: black;'>Done</a></span> ";
                              echo "<span class='badge badge-warning'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Queue'style='color: black;'>Queue</a></span> ";
                              echo "<span class='badge badge-danger'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Cancelled'style='color: black;'>Cancelled</a></span> ";
                              echo "<span class='badge badge-info'><a href='update_status.php?id=" . $row['queue_id'] . "&status=On-Going'style='color: black;'>On-Going</a></span>";
                              echo "</td>";
                              echo "</tr>";
                          }
                        }
                          else{
                            echo "<td>No Data</td>";
                          }
                          ?>
                      </tbody>
                  </table>


                </div>
                <!-- /.table-responsive -->
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                
                
              </div>
              <!-- /.card-footer -->
            </div>    
    </section>
    <!-- /.table -->  
    <!-- Cancelled table --> 
    <section class="content">
      <div class="container-fluid">



            <!-- TABLE: LATEST ORDERS -->
            <div class="card">
              <div class="card-header border-transparent">
                <h3 class="card-title">Cancelled</h3>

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
                          $query = "SELECT queue_id, name, status FROM queue where status = 'Cancelled' ";
                          $result = $conn->query($query);
                          if ($result && $result->num_rows > 0){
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
                              }

                              echo "<td><span class='badge badge-{$badgeClass}'>" . htmlspecialchars($row['status']) . "</span></td>";
                              echo "<td>";
                              echo "<span class='badge badge-success'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Done'style='color: black;'>Done</a></span> ";
                              echo "<span class='badge badge-warning'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Queue'style='color: black;'>Queue</a></span> ";
                              echo "<span class='badge badge-danger'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Cancelled'style='color: black;'>Cancelled</a></span> ";
                              echo "<span class='badge badge-info'><a href='update_status.php?id=" . $row['queue_id'] . "&status=On-Going'style='color: black;'>On-Going</a></span>";
                              echo "</td>";
                              echo "</tr>";
                          }
                        }
                          else{
                            echo "<td>No Data</td>";
                          }
                          ?>
                      </tbody>
                  </table>


                </div>
                <!-- /.table-responsive -->
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                
                
              </div>
              <!-- /.card-footer -->
            </div>    
    </section>
    <!-- /.table -->                     
    <!-- Queue table --> 
    <section class="content">
      <div class="container-fluid">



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
                          $query = "SELECT queue_id, name, status FROM queue where status = 'Queue' ";
                          $result = $conn->query($query);
                          if ($result && $result->num_rows > 0){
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
                              }

                              echo "<td><span class='badge badge-{$badgeClass}'>" . htmlspecialchars($row['status']) . "</span></td>";
                              echo "<td>";
                              echo "<span class='badge badge-success'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Done'style='color: black;'>Done</a></span> ";
                              echo "<span class='badge badge-warning'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Queue'style='color: black;'>Queue</a></span> ";
                              echo "<span class='badge badge-danger'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Cancelled'style='color: black;'>Cancelled</a></span> ";
                              echo "<span class='badge badge-info'><a href='update_status.php?id=" . $row['queue_id'] . "&status=On-Going'style='color: black;'>On-Going</a></span>";
                              echo "</td>";
                              echo "</tr>";
                          }
                        }
                          else{
                            echo "<td>No Data</td>";
                          }
                          ?>
                      </tbody>
                  </table>


                </div>
                <!-- /.table-responsive -->
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                
                
              </div>
              <!-- /.card-footer -->
            </div>    
    </section>
    <!-- /.table -->
    <!-- On-going table --> 
    <section class="content">
      <div class="container-fluid">



            <!-- TABLE: LATEST ORDERS -->
            <div class="card">
              <div class="card-header border-transparent">
                <h3 class="card-title">On-going</h3>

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
              <div class="card-body">
                
                <table id="example1" class="table table-bordered table-striped">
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
                          $query = "SELECT queue_id, name, status FROM queue where status = 'On-Going' ";
                          $result = $conn->query($query);
                          if ($result && $result->num_rows > 0){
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
                              }

                              echo "<td><span class='badge badge-{$badgeClass}'>" . htmlspecialchars($row['status']) . "</span></td>";
                              echo "<td>";
                              echo "<span class='badge badge-success'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Done'style='color: black;'>Done</a></span> ";
                              echo "<span class='badge badge-warning'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Queue'style='color: black;'>Queue</a></span> ";
                              echo "<span class='badge badge-danger'><a href='update_status.php?id=" . $row['queue_id'] . "&status=Cancelled'style='color: black;'>Cancelled</a></span> ";
                              echo "<span class='badge badge-info'><a href='update_status.php?id=" . $row['queue_id'] . "&status=On-Going'style='color: black;'>On-Going</a></span>";
                              echo "</td>";
                              echo "</tr>";
                          }
                        }
                          else{
                            echo "<td>No Data</td>";
                          }
                          ?>
                      </tbody>
                  </table>


               
                <!-- /.table-responsive -->
              </div>
              <!-- /.card-body -->
              <div class="card-footer clearfix">
                
                
              </div>
              <!-- /.card-footer -->
            </div>    
    </section>
    <!-- /.table -->    

  </div>
  <!-- /.content-wrapper -->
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
  <!-- Control Sidebar (optional, can be removed if not needed) -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
    <div class="p-3">
      <h5>Settings</h5>
      <p>Sidebar content</p>
    </div>
  </aside>
  <!-- /.control-sidebar -->

  <!-- Main Footer -->
<?php include 'footer.php' ?>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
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
<!-- DataTables  & Plugins -->
<script src="../../plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="../../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="../../plugins/jszip/jszip.min.js"></script>
<script src="../../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../../plugins/pdfmake/vfs_fonts.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="../../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="dist/js/pages/dashboard2.js"></script>
<script>
  $(function () {
    $("#example1").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
    }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    $('#example2').DataTable({
      "paging": true,
      "lengthChange": false,
      "searching": false,
      "ordering": true,
      "info": true,
      "autoWidth": false,
      "responsive": true,
    });
  });
</script>
</body>
</html>