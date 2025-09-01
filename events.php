<?php
// events.php
require 'classes/db1.php';
session_start();

// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Get type_id from the URL, default to 0 if not provided
$type_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$current_date = date('Y-m-d');

// Check database connection
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}

// Validate type_id
if ($type_id === 0) {
    die('Invalid type_id. Ensure the ID is passed in the URL as ?id=type_id.');
}

// Fetch events based on the type_id
$query = "SELECT e.*, ef.Date, ef.time, ef.location,
                 s.st_name, s.st_phone, 
                 st.name, st.phone,
                 et.type_title
          FROM events e
          INNER JOIN event_info ef ON e.event_id = ef.event_id
          INNER JOIN student_coordinator s ON e.event_id = s.event_id
          INNER JOIN staff_coordinator st ON e.event_id = st.event_id
          INNER JOIN event_type et ON e.type_id = et.type_id
          WHERE e.type_id = $type_id AND ef.Date >= '$current_date'";

$result = mysqli_query($conn, $query);

// Check query execution
if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}

// Fetch the event type title
$type_query = "SELECT type_title FROM event_type WHERE type_id = $type_id";
$type_result = mysqli_query($conn, $type_query);
$type_title = ($type_result && $row = mysqli_fetch_assoc($type_result)) ? $row['type_title'] : 'Events';

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Events - <?php echo htmlspecialchars($type_title ?? ''); ?></title>
    <?php require 'utils/styles.php'; ?>
    <style>
        .content {
            margin: 20px;
            padding: 20px;
        }
        .card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            margin-bottom: 30px;
            padding: 20px;
            display: flex;
            background: #fff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .card-image {
            width: 400px;
            flex-shrink: 0;
            margin-right: 30px;
        }
        .card-image img {
            width: 100%;
            
            
            border-radius: 6px;
        }
        .card-body {
            flex: 1;
        }
        .card-title {
            color: #2c3e50;
            margin-bottom: 15px;
            font-size: 24px;
        }
        .event-details {
            margin-bottom: 20px;
        }
        .event-details p {
            margin: 8px 0;
            color: #555;
        }
        .event-rules {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }
        .event-rules h5 {
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight:bold;
        }
        .coordinator-info {
            display: flex;
            gap: 30px;
            margin: 15px 0;
        }
        .coordinator-block {
            flex: 1;
        }
        .btn-register {
            background: #28a745;
            color: white;
            padding: 10px 25px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
            transition: background 0.3s;
        }
        .btn-register:hover {
            background: #218838;
            color: white;
            text-decoration: none;
        }
        .btn-back {
            margin-top: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <?php require 'utils/header2.php'; ?>

    <div class="content">
        <div class="container">
            <h2><?php echo htmlspecialchars($type_title ?? ''); ?></h2>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($event = mysqli_fetch_assoc($result)): ?>
                    <div class="card">
                        <div class="card-image">
                            <img src="<?php echo htmlspecialchars($event['img_link'] ?? 'placeholder.jpg'); ?>" 
                                 alt="Event Image">
                        </div>
                        <div class="card-body">
                            <h3 class="card-title"><?php echo htmlspecialchars($event['event_title'] ?? ''); ?></h3>
                            
                            <div class="event-details">
                                <p><strong>Department:</strong> <?php echo htmlspecialchars($event['dept'] ?? ''); ?></p>
                                <p><strong>Date:</strong> <?php echo isset($event['Date']) ? date('d-m-Y', strtotime($event['Date'])) : ''; ?></p>
                                <p><strong>Time:</strong> <?php echo isset($event['time']) ? date('h:i A', strtotime($event['time'])) : ''; ?></p>
                                <p><strong>Location:</strong> <?php echo htmlspecialchars($event['location'] ?? ''); ?></p>
                                <p><strong>Winning Price:</strong> ₹<?php echo htmlspecialchars($event['event_price'] ?? '0'); ?></p>
                            </div>

                            <div class="event-rules">
                                <h5>Event Rules & Guidelines</h5>
                                <div><?php echo nl2br(htmlspecialchars($event['rules'] ?? '')); ?></div>
                            </div>

                            <div class="coordinator-info">
                                <div class="coordinator-block">
                                    <h5>Student Coordinator</h5>
                                    <p><?php echo htmlspecialchars($event['st_name'] ?? ''); ?></p>
                                    <p>Phone: <?php echo htmlspecialchars($event['st_phone'] ?? ''); ?></p>
                                </div>
                                <div class="coordinator-block">
                                    <h5>Staff Coordinator</h5>
                                    <p><?php echo htmlspecialchars($event['name'] ?? ''); ?></p>
                                    <p>Phone: <?php echo htmlspecialchars($event['phone'] ?? ''); ?></p>
                                </div>
                            </div>
                            
                            <a href="register.php?event_id=<?php echo isset($event['event_id']) ? (int)$event['event_id'] : 0; ?>&type_id=<?php echo isset($event['type_id']) ? (int)$event['type_id'] : 0; ?>" 
                               class="btn-register">Register Now</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No events found for this type.</p>
            <?php endif; ?>

            <a href="index.php" class="btn btn-default btn-back">
                <span class="glyphicon glyphicon-circle-arrow-left"></span> Back
            </a>
        </div>
    </div>

    <?php require 'utils/footer.php'; ?>
</body>
</html>