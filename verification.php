<?php

$order_success = isset($_GET['order_success']) && $_GET['order_success'] === 'true';
?>
<!DOCTYPE html>
<html lang="en">
<head>

<title>dos studios.</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="admin/plugins/fontawesome-free/css/all.min.css">
  <!-- fullCalendar -->
  <link rel="stylesheet" href="admin/plugins/fullcalendar/main.css">
  <!-- Theme style -->

  <link rel="stylesheet" href="admin/dist/css/adminlte.min.css">
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="author" content="Untree.co">
  <link rel="shortcut icon" href="favicon.png">

  <meta name="description" content="" />
  <meta name="keywords" content="" />
  

  <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600, 700,900|Oswald:400,700" rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <link rel="stylesheet" href="fonts/icomoon/style.css">
  <!-- fullCalendar -->

  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/magnific-popup.css">
  <link rel="stylesheet" href="css/jquery-ui.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">

  <link rel="stylesheet" href="css/aos.css">
  <link rel="stylesheet" href="css/fancybox.min.css">

  <link rel="stylesheet" href="css/style.css">
</head>
<body data-spy="scroll" data-target=".site-navbar-target" data-offset="200">
<div class="site-wrap">

<div class="site-mobile-menu site-navbar-target">
  <div class="site-mobile-menu-header">
    <div class="site-mobile-menu-close mt-3">
      <span class="icon-close2 js-menu-toggle"></span>
    </div>
  </div>
  <div class="site-mobile-menu-body"></div>
</div>

<header class="header-bar d-flex d-lg-block align-items-center site-navbar-target" data-aos="fade-right">
  <div class="site-logo">
    <a href="index.php">dos.</a>
  </div>

  <div class="d-inline-block d-lg-none ml-md-0 ml-auto py-3" style="position: relative; top: 3px;"><a href="#" class="site-menu-toggle js-menu-toggle "><span class="icon-menu h3"></span></a></div>

  <div class="main-menu">
    <ul class="js-clone-nav">
      <li><a href="#section-contact" class="nav-link">Reserve</a></li>
    </ul>
    <ul class="social js-clone-nav">
      <li><a href="#"><span class="icon-instagram"></span></a></li>
      <li><a href="#"><span class="icon-facebook"></span></a></li>
      <li><a href="#"><i class="fab fa-tiktok"></i></a></li>
      <li><a href="#"><span class="icon-linkedin"></span></a></li>
    </ul>
  </div>
</header> 
<section class="content">
  <div class="container-fluid" style="max-width: 80%; margin: 0 auto;">
    <div class="row">
      <div class="col-md-2"> <!-- Reduced col width -->
        <div class="sticky-top mb-1"> <!-- Smaller margin bottom -->
          <div class="card" style="padding: 5px; display: none;"> <!-- Reduced padding -->
            <div class="card-header" style="padding: 5px;">
              <h4 class="card-title" style="font-size: 1rem;">Draggable Events</h4> <!-- Smaller font -->
            </div>
            <div class="card-body" style="padding: 5px; ">
              <!-- The events -->
              <div id="external-events">
                <div class="external-event bg-success" style="font-size: 0.9rem; padding: 3px;">Lunch</div>
                <div class="external-event bg-warning" style="font-size: 0.9rem; padding: 3px;">Go home</div>
                <div class="external-event bg-info" style="font-size: 0.9rem; padding: 3px;">Do homework</div>
                <div class="external-event bg-primary" style="font-size: 0.9rem; padding: 3px;">Work on UI design</div>
                <div class="external-event bg-danger" style="font-size: 0.9rem; padding: 3px;">Sleep tight</div>
              </div>
            </div>
          </div>

          
        </div>
      </div>

      <div class="col-md-10"> <!-- Wider calendar area -->
        <div class="card card-primary" style="padding: 5px;">
          <div class="card-body p-0" > <!-- Adjusted height for calendar -->
            <!-- The Calendar -->
            <div id="calendar"></div>
          </div>
        </div>
      </div>
      <!-- <div id="accordion">
          <div class="card card-primary">
            <div class="card-header">
              <h4 class="card-title w-100">
                <a class="d-block w-100" data-toggle="collapse" href="#collapseOne">
                  Collapsible Group Item #1
                </a>
              </h4>
            </div>
            <div id="collapseOne" class="collapse show" data-parent="#accordion">
              <div class="card-body">
              <div class="row">
              <div class="col-md-2"> 
        <div class="sticky-top mb-1"> 
          <div class="card" style="padding: 5px; display: none;"> 
            <div class="card-header" style="padding: 5px;">
              <h4 class="card-title" style="font-size: 1rem;">Draggable Events</h4> 
            </div>
            <div class="card-body" style="padding: 5px; ">
             
              <div id="external-events">
                <div class="external-event bg-success" style="font-size: 0.9rem; padding: 3px;">Lunch</div>
                <div class="external-event bg-warning" style="font-size: 0.9rem; padding: 3px;">Go home</div>
                <div class="external-event bg-info" style="font-size: 0.9rem; padding: 3px;">Do homework</div>
                <div class="external-event bg-primary" style="font-size: 0.9rem; padding: 3px;">Work on UI design</div>
                <div class="external-event bg-danger" style="font-size: 0.9rem; padding: 3px;">Sleep tight</div>
              </div>
            </div>
          </div>

          
        </div>
      </div> 
              <div class="col-md-10"> 
              <div class="card card-primary" style="padding: 5px;">
                <div class="card-body p-0" > 
                 
                  <div id="calendar"></div>
                </div>
              </div>
            </div>
              </div>
              </div>
            </div>
          </div>

        </div>
    </div> -->
  </div>
</section>


    <section class="site-section" id="section-contact">
          <div class="container">
            <div class="row justify-content-center">
              <div class="col-md-8">
                <h2 class=" mb-5 heading">Reserve now</h2>
                    <form action="submit.php" method="POST">
                      <div class="row form-group">

                      <div class="row form-group">
    <div class="col-md-12">
        <label for="email">Date</label> 
        <input type="date" id="booking_date" name="booking_date" class="form-control" required>
    </div>
</div>

<div class="col-md-12">
    <label for="booking_time">Select a Time Frame</label> 
    <select id="booking_time" name="booking_time" class="form-control" required>
        <option value="" disabled selected>Time Frame</option>
        <option value="1">10:00am - 11:30am</option>
        <option value="2">11:30am - 1:00pm</option>
        <option value="3">1:00pm - 2:30pm</option>
        <option value="4">2:30pm - 4:00pm</option>
        <option value="5">4:00pm - 5:30pm</option>
        <option value="6">5:30pm - 7:00pm</option>
    </select>
</div>

<div class="col-md-12">
    <label for="studio">Select Studio</label> 
    <select id="studio" name="studio" class="form-control" required>
        <option value="" disabled selected>Select Studio</option>
        <option value="1">Studio 1</option>
        <option value="2">Studio 2</option>
    </select>
</div>




                        <div class="col-md-6 mb-3 mb-md-0">
                          <label for="fname">First Name</label>
                          <input type="text" id="fname" name="fname" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                          <label for="lname">Last Name</label>
                          <input type="text" id="lname" name="lname" class="form-control" required>
                        </div>
                      </div>

                      <div class="row form-group">
                        <div class="col-md-12">
                          <label for="email">Email</label> 
                          <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                      </div>
                      



                  <!-- package photo -->
                  <!-- <div class="col-md-12 mb-4" data-aos="fade-up">
                    <div class="d-md-flex d-block blog-entry align-items-start">
                      <div class="mr-0 mr-md-5 mb-3 img-wrap"> 
                        <a href="[image_name_loc]" class="d-block photo-item" data-fancybox="package">
                          <img src="[image_name_loc]" alt="Image" class="img-fluid mb-0">
                        </a>
                      </div>
                      <div>
                        <h2 class="mt-0 mb-2">[Package Name]</h2>
                        <div class="meta mb-3">[Package Price]</div>
                        <div class="meta mb-3">[Package Description]</div>

                        <button onclick="changeValue(this.nextElementSibling, -1)">-</button>
                        <input type="number" value="1" min="1">
                        <button onclick="changeValue(this.previousElementSibling, 1)">+</button>
                      </div>
                    </div>
                  </div> -->
                  <?php
                  include 'admin/controls/conn.php';
                  $query = "SELECT id, image_name_location, price, package_name, description FROM packages";
                  $result = $conn->query($query);

                  while ($row = $result->fetch_assoc()) {
                      echo '<div class="col-md-12 mb-4" data-aos="fade-up">
                              <div class="d-md-flex d-block blog-entry align-items-start">
                                  <div class="mr-0 mr-md-5 mb-3 img-wrap"> 
                                      <a href="' . htmlspecialchars($row['image_name_location']) . '" class="d-block photo-item" data-fancybox="package">
                                          <img src="' . htmlspecialchars($row['image_name_location']) . '" alt="Image" class="img-fluid mb-0">
                                      </a>
                                  </div>
                                  <div>
                                      <h2 class="mt-0 mb-2" data-package-name="' . htmlspecialchars($row['package_name']) . '">' . htmlspecialchars($row['package_name']) . '</h2>
                                      <div class="meta mb-3">P' . htmlspecialchars($row['price']) . '</div>
                                      <div class="meta mb-3">' . htmlspecialchars($row['description']) . '</div>

                                      <button type="button" onclick="changeValue(this.nextElementSibling, -1)"style="background-color: transparent; border: none; color: inherit; font-size: inherit;">-</button>
                                      <input type="text" value="0" min="0" class="package-quantity" data-id="' . $row['id'] . '" data-price="' . $row['price'] . '" data-name="' . htmlspecialchars($row['package_name']) . '" style="background-color: transparent; border: none; outline: none; color: inherit; font-size: inherit; width: 50px; text-align: center;" oninput="this.value = this.value.replace(/[^0-9]/g, \'\');">
                                      <button type="button" onclick="changeValue(this.previousElementSibling, 1)"style="background-color: transparent; border: none; color: inherit; font-size: inherit;" >+</button>
                                  </div>
                              </div>
                          </div>';
                  }

                 
                  ?>

                  <!-- Total Price Display -->
                  <div>
                  Total Price: P<input type="number" id="txtTotalPrice" readonly value="0" style="background-color: transparent; border: none; outline: none; color: inherit; font-size: inherit;">

        <input type="hidden" id="hiddenTotalPrice" name="total_price">
        <input type="hidden" id="hiddenpackagelist" name="package_list" value="">
    </div>
                      <!-- <div class="row form-group">
                        <div class="col-md-12">
                          <label for="subject">Subject</label> 
                          <input type="text" id="subject" name="subject" class="form-control" required>
                        </div>
                      </div>

                      <div class="row form-group mb-5">
                        <div class="col-md-12">
                          <label for="message">Message</label> 
                          <textarea name="message" id="message" cols="30" rows="7" class="form-control" required></textarea>
                        </div>
                      </div> -->

                      <div class="row form-group">
                        <div class="col-md-12">
                          <input type="submit" value="Submit" class="btn btn-primary btn-md">
                        </div>
                      </div>
                    </form>
                    


              </div>
            </div>
          </div>
        </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
<!-- jQuery -->
<script src="admin/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="admin/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- jQuery UI -->
<script src="admin/plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- AdminLTE App -->
<script src="admin/dist/js/adminlte.min.js"></script>
<!-- fullCalendar 2.2.5 -->
<script src="admin/plugins/moment/moment.min.js"></script>
<script src="admin/plugins/fullcalendar/main.js"></script>

<!-- Page specific script -->


<?php


// Get current date to only fetch future bookings
$current_date = date('Y-m-d');

// Prepare query to fetch future bookings along with the studio column
$query = "SELECT booking_date, booking_time, studio FROM sales WHERE booking_date >= ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $current_date);
$stmt->execute();
$result = $stmt->get_result();

// Define time slots based on `booking_time`
$time_slots = [
    1 => '10:00am - 11:30am',
    2 => '11:30am - 1:00pm',
    3 => '1:00pm - 2:30pm',
    4 => '2:30pm - 4:00pm',
    5 => '4:00pm - 5:30pm',
    6 => '5:30pm - 7:00pm',
];

// Create an array to store the events
$events = [];

while ($row = $result->fetch_assoc()) {
    $date = $row['booking_date'];
    $time_key = $row['booking_time'];
    $studio = $row['studio'];

    // Set title based on time slot
    $title = isset($time_slots[$time_key]) ? $time_slots[$time_key] . ' (Reserved)' : 'Reserved';

    // Determine color based on studio value
    if ($studio == 1) {
        $color = '#FFD700'; // Yellow
    } elseif ($studio == 2) {
        $color = '#FFA500'; // Orange
    } else {
        $color = '#f56954'; // Default color (red) for any other value
    }

    // Prepare data for the calendar event
    $events[] = [
        'title' => $title,
        'start' => $date,
        'backgroundColor' => $color,
        'borderColor' => $color,
        'allDay' => true
    ];
}

$stmt->close();
$conn->close();
?>

<!-- JavaScript -->
<script src="plugins/jquery/jquery.min.js"></script>
<script>
$(document).ready(function() {
    $('#booking_date').change(function() {
        const selectedDate = $(this).val();
        
        if (selectedDate) {
            // AJAX request to check availability based on selected date
            $.ajax({
                url: 'check_availability.php',
                type: 'POST',
                data: { date: selectedDate },
                dataType: 'json',
                success: function(response) {
                    // Disable unavailable time slots
                    $('#booking_time option').each(function() {
                        const value = $(this).val();
                        if (response.unavailable_times.includes(parseInt(value))) {
                            $(this).prop('disabled', true);
                        } else {
                            $(this).prop('disabled', false);
                        }
                    });

                    // Disable unavailable studios
                    $('#studio option').each(function() {
                        const value = $(this).val();
                        if (response.unavailable_studios.includes(parseInt(value))) {
                            $(this).prop('disabled', true);
                        } else {
                            $(this).prop('disabled', false);
                        }
                    });
                }
            });
        }
    });
});
</script>
<script>
  $(function () {

    /* initialize the external events
     -----------------------------------------------------------------*/
    function ini_events(ele) {
      ele.each(function () {

        // create an Event Object (https://fullcalendar.io/docs/event-object)
        // it doesn't need to have a start or end
        var eventObject = {
          title: $.trim($(this).text()) // use the element's text as the event title
        }

        // store the Event Object in the DOM element so we can get to it later
        $(this).data('eventObject', eventObject)

        // make the event draggable using jQuery UI
        $(this).draggable({
          zIndex        : 1070,
          revert        : true, // will cause the event to go back to its
          revertDuration: 0  //  original position after the drag
        })

      })
    }

    ini_events($('#external-events div.external-event'))

    /* initialize the calendar
     -----------------------------------------------------------------*/
    //Date for the calendar events (dummy data)
    var date = new Date()
    var d    = date.getDate(),
        m    = date.getMonth(),
        y    = date.getFullYear()

    var Calendar = FullCalendar.Calendar;
    var Draggable = FullCalendar.Draggable;

    var containerEl = document.getElementById('external-events');
    var checkbox = document.getElementById('drop-remove');
    var calendarEl = document.getElementById('calendar');

    // initialize the external events
    // -----------------------------------------------------------------

    new Draggable(containerEl, {
      itemSelector: '.external-event',
      eventData: function(eventEl) {
        return {
          title: eventEl.innerText,
          backgroundColor: window.getComputedStyle( eventEl ,null).getPropertyValue('background-color'),
          borderColor: window.getComputedStyle( eventEl ,null).getPropertyValue('background-color'),
          textColor: window.getComputedStyle( eventEl ,null).getPropertyValue('color'),
        };
      }
    });

    var calendar = new Calendar(calendarEl, {
      headerToolbar: {
        left  : 'prev,next today',
        center: 'title',
        right : 'dayGridMonth,timeGridWeek,timeGridDay'
      },
      themeSystem: 'bootstrap',
      //Random default events
      events: <?php echo json_encode($events); ?>,
     
      
      drop      : function(info) {
        // is the "remove after drop" checkbox checked?
        if (checkbox.checked) {
          // if so, remove the element from the "Draggable Events" list
          info.draggedEl.parentNode.removeChild(info.draggedEl);
        }
      }
    });

    calendar.render();
    // $('#calendar').fullCalendar()

    /* ADDING EVENTS */
    var currColor = '#3c8dbc' //Red by default
    // Color chooser button
    $('#color-chooser > li > a').click(function (e) {
      e.preventDefault()
      // Save color
      currColor = $(this).css('color')
      // Add color effect to button
      $('#add-new-event').css({
        'background-color': currColor,
        'border-color'    : currColor
      })
    })
    $('#add-new-event').click(function (e) {
      e.preventDefault()
      // Get value and make sure it is not null
      var val = $('#new-event').val()
      if (val.length == 0) {
        return
      }

      // Create events
      var event = $('<div />')
      event.css({
        'background-color': currColor,
        'border-color'    : currColor,
        'color'           : '#fff'
      }).addClass('external-event')
      event.text(val)
      $('#external-events').prepend(event)

      // Add draggable funtionality
      ini_events(event)

      // Remove event from text input
      $('#new-event').val('')
    })
  })
</script>

<script>
    function changeValue(input, delta) {
        input.value = Math.max(0, parseInt(input.value) + delta);
        updateTotalPrice();
        updatePackageList();
    }

    function updateTotalPrice() {
        let totalPrice = 0;

        document.querySelectorAll('.package-quantity').forEach(input => {
            const quantity = parseInt(input.value);
            const price = parseFloat(input.dataset.price);

            totalPrice += price * quantity;
        });

        // Update both visible and hidden total price fields
        document.getElementById('txtTotalPrice').value = totalPrice.toFixed(2);
        document.getElementById('hiddenTotalPrice').value = totalPrice.toFixed(2);
    }

    // Automatically update hidden total price field before submitting
    function updateHiddenTotalPrice() {
        document.getElementById('hiddenTotalPrice').value = document.getElementById('txtTotalPrice').value;
    }

    // Event listeners to update the price
    document.querySelectorAll('.package-quantity').forEach(input => {
        input.addEventListener('input', updateTotalPrice);
    });
    function updateHiddenPackageList() {
    const packageList = [];
    
    // Loop through each package and get its name if the quantity is more than 0
    document.querySelectorAll('.package-quantity').forEach((input) => {
        const quantity = parseInt(input.value);
        if (quantity > 0) {
            const packageName = input.closest('div').previousElementSibling.querySelector('h2').dataset.packageName;
            packageList.push(`${packageName} x ${quantity}`);
        }
    });

    // Join the package names with '|'
    document.getElementById('hiddenpackagelist').value = packageList.join(' | ');
}
function updatePackageList() {
    // Get all package quantity inputs
    const quantityInputs = document.querySelectorAll('.package-quantity');
    let packageList = [];

    quantityInputs.forEach(input => {
        // Get the current value and check if it's greater than 0
        const quantity = parseInt(input.value, 10);
        if (quantity > 0) {
            // Get the corresponding package name and add it to the list
            const packageName = input.getAttribute('data-name');
            packageList.push(packageName);
        }
    });

    // Concatenate package names with '|'
    const concatenatedPackages = packageList.join(' | ');

    // Set the value of the hidden input
    document.getElementById('hiddenpackagelist').value = concatenatedPackages;
}

// Add event listener to all quantity inputs to call updatePackageList when they change
document.querySelectorAll('.package-quantity').forEach(input => {
    input.addEventListener('input', updatePackageList);
  });
   
    // Initialize the total price on page load
    updateTotalPrice();




</script>


  <script src="js/jquery-migrate-3.0.1.min.js"></script>
  <script src="js/jquery.easing.1.3.js"></script>
  <script src="js/jquery-ui.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.stellar.min.js"></script>
  <script src="js/jquery.countdown.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/aos.js"></script>
  <script src="js/lozad.min.js"></script>
  

  <script src="js/jquery.fancybox.min.js"></script>

  <script src="js/main.js"></script>
</body>
</html>
