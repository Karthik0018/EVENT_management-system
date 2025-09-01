<?php
// viewEvent.php
require 'classes/db1.php';
session_start();

$event_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$result = mysqli_query($conn, "SELECT e.*, ef.Date, ef.time, ef.location,
                                     s.st_name, s.st_phone, 
                                     st.name, st.phone
                              FROM events e
                              INNER JOIN event_info ef ON e.event_id = ef.event_id
                              INNER JOIN student_coordinator s ON e.event_id = s.event_id
                              INNER JOIN staff_coordinator st ON e.event_id = st.event_id
                              WHERE e.event_id = $event_id");

$event = mysqli_fetch_array($result);
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title><?php echo htmlspecialchars($event['event_title']); ?> - Details</title>
    <?php require 'utils/styles.php'; ?>
</head>
<body>
    <?php require 'utils/header2.php'; ?>
    
    <div class="content">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($event['event_title']); ?></h3>
                    <div class="row">
                        <div class="col-md-8">
                            <p>
                                <strong>Department:</strong> <?php echo htmlspecialchars($event['dept']); ?><br>
                                <strong>Date:</strong> <?php echo date('d-m-Y', strtotime($event['Date'])); ?><br>
                                <strong>Time:</strong> <?php echo date('h:i A', strtotime($event['time'])); ?><br>
                                <strong>Location:</strong> <?php echo htmlspecialchars($event['location']); ?><br>
                                <strong>Entry Fee:</strong> ₹<?php echo htmlspecialchars($event['event_price']); ?><br>
                                <strong>Current Participants:</strong> <?php echo htmlspecialchars($event['participents']); ?>
                            </p>
                            
                            <h4>Coordinators</h4>
                            <p>
                                <strong>Student Coordinator:</strong><br>
                                <?php echo htmlspecialchars($event['st_name']); ?> (<?php echo htmlspecialchars($event['st_phone']); ?>)<br>
                                <strong>Staff Coordinator:</strong><br>
                                <?php echo htmlspecialchars($event['name']); ?> (<?php echo htmlspecialchars($event['phone']); ?>)
                            </p>
                            
                            <?php if($event['rules']) { ?>
                                <h4>Rules and Regulations</h4>
                                <div class="rules">
                                    <?php 
                                    $rules = explode("\n", $event['rules']);
                                    foreach($rules as $rule) {
                                        echo "<p>" . htmlspecialchars($rule) . "</p>";
                                    }
                                    ?>
                                </div>
                            <?php } ?>
                        </div>
                        
                        <?php if($event['img_link']) { ?>
                            <div class="col-md-4">
                                <img src="<?php echo htmlspecialchars($event['img_link']); ?>" 
                                     class="img-fluid" alt="Event Image">
                            </div>
                        <?php } ?>
                    </div>
                    
                    <div class="mt-4">
                        <a href="register.php?event_id=<?php echo $event['event_id']; ?>&type_id=<?php echo $event['type_id']; ?>" 
                           class="btn btn-success">Register for this Event</a>
                        <a href="javascript:history.back()" class="btn btn-default">
                            <span class="glyphicon glyphicon-circle-arrow-left"></span> Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php require 'utils/footer.php'; ?>
</body>
</html>