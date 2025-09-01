<?php
include_once 'classes/db1.php';
header('Content-Type: application/json');

if (isset($_GET['event_id'])) {
    $event_id = mysqli_real_escape_string($conn, $_GET['event_id']);
    
    // First query - Event details
    $event_query = "SELECT e.*, ei.Date, ei.time, ei.location, 
                           sc.st_name as student_coordinator, 
                           stc.name as staff_coordinator
                    FROM events e
                    LEFT JOIN event_info ei ON e.event_id = ei.event_id
                    LEFT JOIN student_coordinator sc ON e.event_id = sc.event_id
                    LEFT JOIN staff_coordinator stc ON e.event_id = stc.event_id
                    WHERE e.event_id = ?";
    
    $stmt = mysqli_prepare($conn, $event_query);
    mysqli_stmt_bind_param($stmt, "i", $event_id);
    mysqli_stmt_execute($stmt);
    $event_result = mysqli_stmt_get_result($stmt);
    $event_details = mysqli_fetch_assoc($event_result);
    
    // Second query - Registered students
    $students_query = "SELECT p.* 
                      FROM participent p
                      JOIN registered r ON p.usn = r.usn
                      WHERE r.event_id = ?";
    
    $stmt = mysqli_prepare($conn, $students_query);
    mysqli_stmt_bind_param($stmt, "i", $event_id);
    mysqli_stmt_execute($stmt);
    $students_result = mysqli_stmt_get_result($stmt);
    
    $registered_students = [];
    while ($row = mysqli_fetch_assoc($students_result)) {
        $registered_students[] = $row;
    }
    
    $response = [
        'event' => $event_details,
        'students' => $registered_students
    ];
    
    echo json_encode($response);
} else {
    echo json_encode(['error' => 'No event ID provided']);
}
?>