<?php 
include_once 'classes/db1.php';

// Retrieve the 'id' parameter from GET request 
$id = $_GET['id'];

// Fetch current student coordinator details
$query = "SELECT * FROM student_coordinator WHERE event_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$coordinator = $result->fetch_assoc();

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Event - Update Student Coordinator</title>
    <?php require 'utils/styles.php'; ?>
</head>
<body>
<?php include 'utils/adminHeader.php'; ?>
    <div class="content">
        <div class="container">
            <div class="col-md-6 col-md-offset-3">
                <form method="POST">
                    <label>Student Coordinator Name</label><br>
                    <input type="text" name="st_name" required class="form-control" 
                           value="<?php echo htmlspecialchars($coordinator['st_name']); ?>"><br><br>
                    
                    <label>Student Coordinator Phone</label><br>
                    <input type="text" name="st_phone" required class="form-control" 
                           value="<?php echo htmlspecialchars($coordinator['st_phone']); ?>"><br><br>
                    
                    <button type="submit" name="update" class="btn btn-default">Update</button>
                </form>
            </div>
        </div>
    </div>
    <?php require 'utils/footer.php'; ?>
</body>
</html>

<?php
if (isset($_POST["update"])) {
    $name = $_POST["st_name"];
    $phone = $_POST["st_phone"];
    
    // Prepare statement to prevent SQL injection
    $sql = "UPDATE student_coordinator SET st_name=?, st_phone=? WHERE event_id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $name, $phone, $id);
    
    if ($stmt->execute()) {
        echo "<script>
                alert('Updated Successfully');
                window.location.href = 'Stu_cordinator.php';
              </script>";
    } else {
        echo "<script>
                alert('Update failed: " . $stmt->error . "');
                window.location.href = 'updateStudent.php?id=$id';
              </script>";
    }
    
    $stmt->close();
}
$conn->close();
?>