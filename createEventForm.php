<?php
session_start();
include_once 'classes/db1.php';
$staff_query = "SELECT DISTINCT name, phone FROM staff_coordinator ORDER BY name";
$staff_result = mysqli_query($conn, $staff_query);
$staff_coordinators = [];
while ($row = mysqli_fetch_assoc($staff_result)) {
    $staff_coordinators[] = $row;
}

// Fetch all student coordinators
$student_query = "SELECT DISTINCT st_name, st_phone FROM student_coordinator ORDER BY st_name";
$student_result = mysqli_query($conn, $student_query);
$student_coordinators = [];
while ($row = mysqli_fetch_assoc($student_result)) {
    $student_coordinators[] = $row;
}
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Sahyadri Event Management</title>
    <?php require 'utils/styles.php'; ?>
    <style>
        .form-control::placeholder {
            color: #ccc;
            font-style: italic;
        }
        .form-group {
            margin-bottom: 15px;
            max-width: 600px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
        }
        .form-group textarea {
            width: 100%;
            height: 400px;
            padding: 10px;
            font-size: 14px;
            line-height: 1.5;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            resize: vertical;
        }
    </style>
</head>
<body>
    <?php require 'utils/adminHeader.php'; ?>
    <form method="POST">
        <div class="w3-container">
            <div class="content">
                <div class="container">
                    <div class="col-md-6 col-md-offset-3">
                        <h1>CREATE EVENT</h1>
                        <hr>
                        
                        <label>Event ID:</label><br>
                        <select name="event_id" required class="form-control">
                            <option value="" disabled selected>Select Available Event ID</option>
                            <?php
                            $query = "SELECT event_id FROM events";
                            $result = mysqli_query($conn, $query);
                            $existing_event_ids = [];
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $existing_event_ids[] = (int)$row['event_id'];
                                }
                            }
                            for ($i = 1, $j = 1; $j <= 20; $i++) {
                                if (!in_array($i, $existing_event_ids)) {
                                    echo "<option value='" . $i . "'>" . $i . "</option>";
                                    $j++;
                                }
                            }
                            ?>
                        </select><br><br>

                        <label>Event Name:</label><br>
                        <input type="text" name="event_title" required class="form-control" placeholder="Enter Event Name"><br><br>

                        <label for="dept">Organized by:</label><br>
                        <input type="text" id="dept" name="dept" required class="form-control" placeholder="Enter Department" oninput="this.value = this.value.toUpperCase()"><br><br>

                        <label>Event Price:</label><br>
                        <input type="radio" name="price_option" value="null" checked> Workshop
                        <input type="radio" name="price_option" value="number"> Winning Price <br>
                        <input type="number" name="event_price" class="form-control" placeholder="Enter Event Price" min="0" disabled><br>

                        <label>Upload Path to Image:</label><br>
                        <input type="text" name="img_link" required class="form-control" placeholder="Enter Image Path"><br><br>

                        <label>Type_ID:</label><br>
                        <select name="type_id" required class="form-control">
                            <option value="" disabled selected>Select Event Type</option>
                            <?php
                            $query = "SELECT type_id, type_title FROM event_type";
                            $result = mysqli_query($conn, $query);
                            if (mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo "<option value='" . $row['type_id'] . "'>" . $row['type_title'] . "</option>";
                                }
                            }
                            ?>
                        </select><br><br>

                        <label>Event Date:</label><br>
                        <input type="date" name="Date" required class="form-control"><br><br>

                        <label>Event Time:</label><br>
                        <input type="time" name="time" required class="form-control"><br><br>

                        <label>Event Location:</label><br>
                        <input type="text" name="location" required class="form-control" placeholder="Enter Location"><br><br>

                        <label>Staff Co-ordinator:</label><br>
<select name="staff_selection" id="staff_selection" required class="form-control">
    <option value="" disabled selected>Select Staff Coordinator</option>
    <option value="new">Add New Staff Coordinator</option>
    <?php foreach ($staff_coordinators as $staff): ?>
        <option value="<?php echo htmlspecialchars($staff['phone']); ?>"><?php echo htmlspecialchars($staff['name']); ?></option>
    <?php endforeach; ?>
</select><br>

<div id="new_staff_fields" style="display: none;">
    <label>Staff Co-ordinator Name:</label><br>
    <input type="text" name="sname" id="sname" class="form-control" placeholder="Enter Staff Co-ordinator Name"><br><br>
</div>

<label>Staff Co-ordinator Phone number:</label><br>
<input type="text" name="phone" id="staff_phone" class="form-control" placeholder="Enter 10 digit Phone number" maxlength="10"><br><br>

<!-- Replace the existing student coordinator fields with this code -->
<label>Student Co-ordinator:</label><br>
<select name="student_selection" id="student_selection" required class="form-control">
    <option value="" disabled selected>Select Student Coordinator</option>
    <option value="new">Add New Student Coordinator</option>
    <?php foreach ($student_coordinators as $student): ?>
        <option value="<?php echo htmlspecialchars($student['st_phone']); ?>"><?php echo htmlspecialchars($student['st_name']); ?></option>
    <?php endforeach; ?>
</select><br>

<div id="new_student_fields" style="display: none;">
    <label>Student Co-ordinator Name:</label><br>
    <input type="text" name="st_name" id="st_name" class="form-control" placeholder="Enter Student Co-ordinator Name"><br><br>
</div>

<label>Student Co-ordinator Phone number:</label><br>
<input type="text" name="st_phone" id="student_phone" class="form-control" placeholder="Enter 10 digit Phone number" maxlength="10"><br><br>

                        <div class="form-group">
                            <label for="rules">Rules and Regulations:</label>
                            <textarea id="rules" name="rules" required class="form-control" placeholder="Enter rules and regulations here..."></textarea>
                        </div>

                        <button type="submit" name="update" class="btn btn-default pull-right">Create Event <span class="glyphicon glyphicon-send"></span></button>
                        <a class="btn btn-default navbar-btn" href="adminPage.php"><span class="glyphicon glyphicon-circle-arrow-left"></span> Back</a>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        document.querySelectorAll('input[name="price_option"]').forEach(option => {
            option.addEventListener('change', function() {
                const priceInput = document.querySelector('input[name="event_price"]');
                if (this.value === 'number') {
                    priceInput.disabled = false;
                    priceInput.required = true;
                } else {
                    priceInput.disabled = true;
                    priceInput.required = false;
                    priceInput.value = '';
                }
            });
        });


        document.addEventListener('DOMContentLoaded', function() {
    // Staff coordinator handling
    const staffSelect = document.getElementById('staff_selection');
    const staffNameField = document.getElementById('sname');
    const staffPhoneField = document.getElementById('staff_phone');
    const newStaffFields = document.getElementById('new_staff_fields');

    staffSelect.addEventListener('change', function() {
        if (this.value === 'new') {
            newStaffFields.style.display = 'block';
            staffNameField.required = true;
            staffPhoneField.value = '';
            staffPhoneField.readOnly = false;
        } else {
            newStaffFields.style.display = 'none';
            staffNameField.required = false;
            staffPhoneField.value = this.value;
            staffPhoneField.readOnly = true;
        }
    });

    // Student coordinator handling
    const studentSelect = document.getElementById('student_selection');
    const studentNameField = document.getElementById('st_name');
    const studentPhoneField = document.getElementById('student_phone');
    const newStudentFields = document.getElementById('new_student_fields');

    studentSelect.addEventListener('change', function() {
        if (this.value === 'new') {
            newStudentFields.style.display = 'block';
            studentNameField.required = true;
            studentPhoneField.value = '';
            studentPhoneField.readOnly = false;
        } else {
            newStudentFields.style.display = 'none';
            studentNameField.required = false;
            studentPhoneField.value = this.value;
            studentPhoneField.readOnly = true;
        }
    });
});
    </script>

    <?php require 'utils/footer.php'; ?>
</body>
</html>

<?php
// session_start();
// include_once 'classes/db1.php';
$staff_query = "SELECT DISTINCT name, phone FROM staff_coordinator ORDER BY name";
$staff_result = mysqli_query($conn, $staff_query);
$staff_coordinators = [];
while ($row = mysqli_fetch_assoc($staff_result)) {
    $staff_coordinators[] = $row;
}

// Fetch all student coordinators
$student_query = "SELECT DISTINCT st_name, st_phone FROM student_coordinator ORDER BY st_name";
$student_result = mysqli_query($conn, $student_query);
$student_coordinators = [];
while ($row = mysqli_fetch_assoc($student_result)) {
    $student_coordinators[] = $row;
}

if (isset($_POST["update"])) {
    $event_id = $_POST["event_id"];
    $event_title = $_POST["event_title"];
    $dept = $_POST["dept"];
    $img_link = $_POST["img_link"];
    $type_id = $_POST["type_id"];
    $rules = $_POST["rules"];
    
    // Handle staff coordinator data
    $staff_name = $_POST['staff_selection'] === 'new' ? $_POST['sname'] : '';
    $staff_phone = $_POST['staff_selection'] === 'new' ? $_POST['phone'] : $_POST['staff_selection'];
    
    // Handle student coordinator data
    $student_name = $_POST['student_selection'] === 'new' ? $_POST['st_name'] : '';
    $student_phone = $_POST['student_selection'] === 'new' ? $_POST['st_phone'] : $_POST['student_selection'];
    
    // Format date and time
    $raw_date = $_POST["Date"];
    $raw_time = $_POST["time"];
    $formatted_date = date('Y-m-d', strtotime($raw_date));
    $formatted_time = date('H:i:s', strtotime($raw_time));
    $location = $_POST["location"];
    
    // Handle event price
    $event_price = null;
    if ($_POST["price_option"] === "number" && !empty($_POST["event_price"])) {
        $event_price = $_POST["event_price"];
    }

    // Validate phone numbers
    if (!preg_match('/^[0-9]{10}$/', $staff_phone) || !preg_match('/^[0-9]{10}$/', $student_phone)) {
        echo "<script>
              alert('Please enter valid 10-digit phone numbers.');
              window.location.href='createEventForm.php';
              </script>";
        exit();
    }

    if (!empty($event_id) && !empty($event_title) && !empty($img_link) && !empty($type_id)) {
        include 'classes/db1.php';
        $conn->begin_transaction();
        
        try {
            // 1. Insert into events table
            $stmt1 = $conn->prepare("INSERT INTO events (event_id, event_title, event_price, img_link, type_id, rules, dept) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if (!$stmt1 || !$stmt1->bind_param("isisiss", $event_id, $event_title, $event_price, $img_link, $type_id, $rules, $dept)) {
                throw new Exception($conn->error);
            }
            if (!$stmt1->execute()) {
                throw new Exception($stmt1->error);
            }

            // 2. Insert into event_info table
            $stmt2 = $conn->prepare("INSERT INTO event_info (event_id, Date, time, location) VALUES (?, ?, ?, ?)");
            if (!$stmt2 || !$stmt2->bind_param("isss", $event_id, $formatted_date, $formatted_time, $location)) {
                throw new Exception($conn->error);
            }
            if (!$stmt2->execute()) {
                throw new Exception($stmt2->error);
            }

            // 3. Insert into student_coordinator table - note removal of sid
            $final_student_name = $_POST['student_selection'] === 'new' ? $student_name : 
                                (array_filter($student_coordinators, function($coord) use ($student_phone) {
                                    return $coord['st_phone'] === $student_phone;
                                })[0]['st_name'] ?? '');
                                
            $stmt3 = $conn->prepare("INSERT INTO student_coordinator (st_name, st_phone, event_id) VALUES (?, ?, ?)");
            if (!$stmt3 || !$stmt3->bind_param("ssi", $final_student_name, $student_phone, $event_id)) {
                throw new Exception($conn->error);
            }
            if (!$stmt3->execute()) {
                throw new Exception($stmt3->error);
            }

            // 4. Insert into staff_coordinator table - note removal of stid
            $final_staff_name = $_POST['staff_selection'] === 'new' ? $staff_name : 
                              (array_filter($staff_coordinators, function($coord) use ($staff_phone) {
                                  return $coord['phone'] === $staff_phone;
                              })[0]['name'] ?? '');
                              
            $stmt4 = $conn->prepare("INSERT INTO staff_coordinator (name, phone, event_id) VALUES (?, ?, ?)");
            if (!$stmt4 || !$stmt4->bind_param("ssi", $final_staff_name, $staff_phone, $event_id)) {
                throw new Exception($conn->error);
            }
            if (!$stmt4->execute()) {
                throw new Exception($stmt4->error);
            }

            $conn->commit();
            echo "<script>
                  alert('Event Created Successfully!');
                  window.location.href='adminPage.php';
                  </script>";

        } catch (Exception $e) {
            $conn->rollback();
            error_log("Event creation failed: " . $e->getMessage());
            
            $error_message = $e->getMessage();
            if (strpos($error_message, 'Duplicate entry') !== false) {
                $error_message = "This event ID already exists. Please choose a different ID.";
            } elseif (strpos($error_message, 'foreign key constraint') !== false) {
                $error_message = "Invalid reference to another table. Please check your inputs.";
            }
            
            echo "<script>
                  alert('Event creation failed: " . addslashes($error_message) . "');
                  window.location.href='createEventForm.php';
                  </script>";
        } finally {
            if (isset($stmt1)) $stmt1->close();
            if (isset($stmt2)) $stmt2->close();
            if (isset($stmt3)) $stmt3->close();
            if (isset($stmt4)) $stmt4->close();
            $conn->close();
        }
    } else {
        echo "<script>
              alert('All fields are required');
              window.location.href='createEventForm.php';
              </script>";
    }
}
?>