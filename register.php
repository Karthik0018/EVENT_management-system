<?php
// register.php
require 'classes/db1.php';
session_start();

$event_id = isset($_GET['event_id']) ? (int)$_GET['event_id'] : 0;
$type_id = isset($_GET['type_id']) ? (int)$_GET['type_id'] : 0;

// Get current date for validation
$current_date = date('Y-m-d');

// Function to check if student is already registered for an event
function isAlreadyRegistered($conn, $usn, $event_id) {
    $query = mysqli_query($conn, "SELECT * FROM registered WHERE usn = '$usn' AND event_id = $event_id");
    return mysqli_num_rows($query) > 0;
}

// Function to check for date conflicts
function hasDateConflict($conn, $usn, $event_date) {
    $query = mysqli_query($conn, "SELECT ei.Date 
                                 FROM registered r
                                 JOIN events e ON r.event_id = e.event_id
                                 JOIN event_info ei ON e.event_id = ei.event_id
                                 WHERE r.usn = '$usn' AND ei.Date = '$event_date'");
    return mysqli_num_rows($query) > 0;
}

function hasOpenEvents($events_array, $current_date) {
    foreach ($events_array as $event) {
        if ($event['Date'] >= $current_date) {
            return true;
        }
    }
    return false;
}

$show_registration_form = false;
$student_data = null;

if (isset($_POST['usn'])) {
    $usn = mysqli_real_escape_string($conn, $_POST['usn']);
    
    // Query the database for the participant with the given USN
    $student = mysqli_query($conn, "SELECT * FROM participent WHERE usn = '$usn'");
    
    // Fetch the data as an associative array
    $student_data = mysqli_fetch_assoc($student);
}

// Get available events
$events_query = "SELECT e.*, ei.Date, et.type_title 
                 FROM events e
                 INNER JOIN event_info ei ON e.event_id = ei.event_id
                 INNER JOIN event_type et ON e.type_id = et.type_id
                 WHERE ei.Date >= '$current_date'";

if($event_id > 0) {
    $events_query .= " AND e.event_id = $event_id";
} elseif($type_id > 0) {
    $events_query .= " AND e.type_id = $type_id";
}

$events = mysqli_query($conn, $events_query);

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['register'])) {
        $usn = mysqli_real_escape_string($conn, $_POST['usn']);
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $branch = mysqli_real_escape_string($conn, $_POST['branch']);
        $sem = (int)$_POST['sem'];
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $phone = mysqli_real_escape_string($conn, $_POST['phone']);
        $college = mysqli_real_escape_string($conn, $_POST['college']);
        
        // First, insert or update participant details
        if(!$student_data) {
            mysqli_query($conn, "INSERT INTO participent (usn, name, branch, sem, email, phone, college) 
                               VALUES ('$usn', '$name', '$branch', $sem, '$email', '$phone', '$college')");
        } else {
            mysqli_query($conn, "UPDATE participent 
                               SET sem = $sem, email = '$email', phone = '$phone' 
                               WHERE usn = '$usn'");
        }
        
        // Then register for selected events
        if(isset($_POST['events'])) {
            foreach($_POST['events'] as $event_id) {
                if(!isAlreadyRegistered($conn, $usn, $event_id)) {
                    mysqli_query($conn, "INSERT INTO registered (usn, event_id) VALUES ('$usn', $event_id)");
                }
            }
        }
        
        echo "<script>
        alert('Registration completed successfully!');
        window.location.href='index.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Event Registration</title>
    <?php require 'utils/styles.php'; ?>
    <style>
        .event-warning {
            color: #856404;
            background-color: #fff3cd;
            border-color: #ffeeba;
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
        }
    </style>
    <script>
        function checkDateConflicts() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"][name="events[]"]');
            const dates = {};
            const warnings = document.getElementsByClassName('date-conflict-warning');
            
            // Remove existing date conflict warnings
            while(warnings.length > 0) {
                warnings[0].remove();
            }
            
            checkboxes.forEach(checkbox => {
                if (checkbox.checked) {
                    const date = checkbox.getAttribute('data-date');
                    if (dates[date]) {
                        dates[date].push(checkbox);
                    } else {
                        dates[date] = [checkbox];
                    }
                }
            });
            
            // Show warnings for dates with multiple selections
            for (const date in dates) {
                if (dates[date].length > 1) {
                    dates[date].forEach(checkbox => {
                        if (!checkbox.nextElementSibling.querySelector('.date-conflict-warning')) {
                            const warning = document.createElement('div');
                            warning.className = 'event-warning date-conflict-warning';
                            warning.textContent = 'Warning: You have selected multiple events on this date.';
                            checkbox.parentElement.appendChild(warning);
                        }
                    });
                }
            }
        }
    </script>
</head>
<body>
    <?php require 'utils/header2.php'; ?>
    
    <div class="content">
        <div class="container">
            <h2>Event Registration</h2>
            
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger">
                    <?php 
                    echo $_SESSION['error'];
                    unset($_SESSION['error']);
                    ?>
                </div>
            <?php endif; ?>

            <!-- USN Search Form -->
            <?php if(!isset($_POST['usn'])): ?>
                <form method="post" class="mb-4">
                    <div class="form-group">
                        <label for="usn">Enter your USN to begin:</label>
                        <input type="text" class="form-control" id="usn" name="usn" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            <?php endif; ?>

            <!-- Registration Form -->
            <?php if(isset($_POST['usn']) || $show_registration_form): ?>
                <form method="post" action="">
                    <input type="hidden" name="usn" value="<?php echo htmlspecialchars($_POST['usn']); ?>">
                    
                    <!-- Personal Information -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h4 class="card-title">Personal Information</h4>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>USN:</label>
                                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($_POST['usn']); ?>" readonly>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Name:</label>
                                        <input type="text" class="form-control" name="name" 
                                               value="<?php echo isset($student_data) ? htmlspecialchars($student_data['name']) : ''; ?>"
                                               required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Branch:</label>
                                        <input type="text" class="form-control" name="branch"
                                               value="<?php echo isset($student_data) ? htmlspecialchars($student_data['branch']) : ''; ?>"
                                               required>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Semester:</label>
                                        <input type="number" class="form-control" name="sem" min="1" max="8"
                                               value="<?php echo isset($student_data) ? htmlspecialchars($student_data['sem']) : ''; ?>"
                                               required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Email:</label>
                                        <input type="email" class="form-control" name="email"
                                               value="<?php echo isset($student_data) ? htmlspecialchars($student_data['email']) : ''; ?>"
                                               required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>Phone:</label>
                                        <input type="tel" 
                                               class="form-control" 
                                               name="phone"
                                               pattern="[0-9]{10}"
                                               maxlength="10"
                                               minlength="10"
                                               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                                               title="Please enter exactly 10 digits"
                                               value="<?php echo isset($student_data) ? htmlspecialchars($student_data['phone']) : ''; ?>"
                                               required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label>College:</label>
                                        <input type="text" class="form-control" name="college"
                                               value="<?php echo isset($student_data) ? htmlspecialchars($student_data['college']) : ''; ?>"
                                               required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Event Selection -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h4 class="card-title">
                                <?php echo ($event_id > 0 || $type_id > 0) ? 'Event Name' : 'Select Events'; ?>
                            </h4>
                            
                            <?php 
                            $all_events = array();
                            $has_available_events = false;
                            $is_registered_for_any = false;
                            
                            while($event = mysqli_fetch_array($events)): 
                                $all_events[] = $event;
                                $is_registered = isset($_POST['usn']) ? 
                                    isAlreadyRegistered($conn, $_POST['usn'], $event['event_id']) : false;
                                $has_conflict = isset($_POST['usn']) ? 
                                    hasDateConflict($conn, $_POST['usn'], $event['Date']) : false;
                                $event_closed = $event['Date'] < $current_date;
                                
                                // Check if this event should be auto-selected based on event_id or type_id
                                $auto_select = ($event_id > 0 && $event['event_id'] == $event_id) || 
                                              ($type_id > 0 && $event['type_id'] == $type_id);
                                
                                if (!$event_closed && !$is_registered) {
                                    $has_available_events = true;
                                }
                                if ($is_registered) {
                                    $is_registered_for_any = true;
                                }
                            ?>
                                
                                <div class="mb-3">
                                    <?php if($auto_select): ?>
                                        <!-- Hidden input to submit the event -->
                                        <input type="hidden" name="events[]" value="<?php echo $event['event_id']; ?>">
                                        <div>
                                            <strong><?php echo htmlspecialchars($event['event_title']); ?></strong>
                                            (<?php echo htmlspecialchars($event['type_title']); ?>) - 
                                            <?php echo date('d-m-Y', strtotime($event['Date'])); ?>
                                        </div>
                                    <?php else: ?>
                                        <!-- Only show checkbox if no event_id or type_id parameter -->
                                        <?php if(!$event_id && !$type_id): ?>
    <div class="form-check">
        <input type="checkbox" class="form-check-input" 
               name="events[]" 
               value="<?php echo $event['event_id']; ?>"
               data-date="<?php echo $event['Date']; ?>"
               onchange="checkDateConflicts()"
               <?php echo ($is_registered || $event_closed) ? 'disabled' : ''; ?>>
        <label class="form-check-label">
            <?php echo htmlspecialchars($event['event_title']); ?>
            (<?php echo htmlspecialchars($event['type_title']); ?>) - 
            <?php echo date('d-m-Y', strtotime($event['Date'])); ?>
        </label>
    </div>
<?php endif; ?>
                                    <?php endif; ?>
                                    
                                    <?php if($is_registered): ?>
    <div class="event-warning">You are already registered for this event.</div>
<?php elseif($event_closed): ?>
    <div class="event-warning">This event has already passed.</div>
<?php elseif($has_conflict || ($auto_select && $has_conflict)): ?>
    <div class="event-warning">Warning: You have another event on this date.</div>
<?php endif; ?>

                                </div>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <button type="submit" name="register" class="btn btn-success" 
                            <?php echo (!$has_available_events) ? 'disabled' : ''; ?>>
                        Complete Registration
                    </button>
                    <a href="index.php" class="btn btn-default">Cancel</a>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <?php require 'utils/footer.php'; ?>
</body>
</html>