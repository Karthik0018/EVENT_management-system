<?php
include_once 'classes/db1.php';

$valid_columns = ['event_title', 'participents', 'event_price', 'st_name', 'name', 'Date', 'time', 'location'];
$sort_by = isset($_GET['sort_by']) && in_array($_GET['sort_by'], $valid_columns) ? $_GET['sort_by'] : 'event_title';

$query = "SELECT e.event_id, e.event_title, e.participents, e.event_price, st.st_name, s.name, 
          DATE_FORMAT(ef.Date, '%d-%m-%Y') AS Date, ef.time, ef.location 
          FROM staff_coordinator s, event_info ef, student_coordinator st, events e 
          WHERE e.event_id = ef.event_id AND e.event_id = s.event_id AND e.event_id = st.event_id 
          ORDER BY $sort_by";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>SCEM_adminPage</title>
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-height: 70vh;
            overflow-y: auto;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .btn-group {
            display: flex;
            gap: 5px;
        }
    </style>
</head>

<body>
    <?php include 'utils/adminHeader.php' ?>

    <div class="content">
        <div class="container">
            <h1>EVENT DETAILS</h1>
            <?php if (mysqli_num_rows($result) > 0) { ?>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><a href="?sort_by=event_title">Event Name</a></th>
                            <th><a href="?sort_by=participents">No. of Participants</a></th>
                            <th><a href="?sort_by=event_price">Price</a></th>
                            <th><a href="?sort_by=st_name">Student Co-ordinator</a></th>
                            <th><a href="?sort_by=name">Staff Co-ordinator</a></th>
                            <th><a href="?sort_by=Date">Date</a></th>
                            <th><a href="?sort_by=time">Time</a></th>
                            <th><a href="?sort_by=location">Location</a></th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = mysqli_fetch_assoc($result)) { 
                            $formatted_time = date('h:i A', strtotime($row['time']));
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['event_title']); ?></td>
                                <td><?php echo htmlspecialchars($row['participents']); ?></td>
                                <td><?php echo htmlspecialchars($row['event_price']); ?></td>
                                <td><?php echo htmlspecialchars($row['st_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['name']); ?></td>
                                <td><?php echo htmlspecialchars($row['Date']); ?></td>
                                <td><?php echo htmlspecialchars($formatted_time); ?></td>
                                <td><?php echo htmlspecialchars($row['location']); ?></td>
                                <td class="btn-group">
                                    <button onclick="viewEventDetails(<?php echo $row['event_id']; ?>)" class="btn btn-info btn-sm">View</button>
                                    <a class="btn btn-danger btn-sm" href="deleteEvent.php?id=<?php echo $row['event_id']; ?>">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <p>No events found.</p>
            <?php } ?>
            <br><br>
            <a class="btn btn-default" href="createEventForm.php">Create Event</a>
            <br><br><br><br>
        </div>
        <a class="btn btn-default" href="Stu_details.php">
            <span class="glyphicon glyphicon-circle-arrow-right"></span> Student details
        </a>
        <a class="btn btn-default" href="Stu_cordinator.php">
            <span class="glyphicon glyphicon-circle-arrow-right"></span> Student Co-ordinator details
        </a>
        <a class="btn btn-default" href="Staff_cordinator.php">
            <span class="glyphicon glyphicon-circle-arrow-right"></span> Staff Co-ordinator details
        </a>
    </div>

    <div id="eventModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="eventDetailsContent"></div>
        </div>
    </div>

    <?php require 'utils/footer.php'; ?>

    <script>
    function viewEventDetails(eventId) {
    const modal = document.getElementById('eventModal');
    const contentDiv = document.getElementById('eventDetailsContent');
    
    contentDiv.innerHTML = 'Loading...';
    modal.style.display = "block";
    
    fetch(`get_event_details.php?event_id=${eventId}`)
        .then(response => response.json())
        .then(data => {
            const event = data.event;
            const students = data.students || [];
            
            let html = `
                <div class="modal-header">
                    <h2 style="margin: 0;">${event.event_title}<button onclick="closeModal()" class="btn btn-primary" style="float: left; margin-right: 10px;">Back</button></h2>
                    
                </div>
                <div class="event-details" style="margin-top: 20px;">
                    <h3>Event Information</h3>
                    <p><strong>Date:</strong> ${event.Date || 'Not specified'}</p>
                    <p><strong>Time:</strong> ${event.time || 'Not specified'}</p>
                    <p><strong>Location:</strong> ${event.location || 'Not specified'}</p>
                    <p><strong>Price:</strong> ₹${event.event_price || '0'}</p>
                    <p><strong>Department:</strong> ${event.dept || 'Not specified'}</p>
                    <p><strong>Student Coordinator:</strong> ${event.student_coordinator || 'Not assigned'}</p>
                    <p><strong>Staff Coordinator:</strong> ${event.staff_coordinator || 'Not assigned'}</p>
                    
                    <h3>Rules</h3>
                    <p>${event.rules || 'No rules specified'}</p>
                    
                    <h3>Registered Students (${students.length})</h3>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>USN</th>
                                <th>Name</th>
                                <th>Branch</th>
                                <th>Semester</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>College</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${students.length ? students.map(student => `
                                <tr>
                                    <td>${student.usn || ''}</td>
                                    <td>${student.name || ''}</td>
                                    <td>${student.branch || ''}</td>
                                    <td>${student.sem || ''}</td>
                                    <td>${student.email || ''}</td>
                                    <td>${student.phone || ''}</td>
                                    <td>${student.college || ''}</td>
                                </tr>
                            `).join('') : '<tr><td colspan="7">No students registered</td></tr>'}
                        </tbody>
                    </table>
                </div>`;
            
            contentDiv.innerHTML = html;
        })
        .catch(error => {
            contentDiv.innerHTML = "Error loading event details";
        });
}

function closeModal() {
    document.getElementById('eventModal').style.display = "none";
}
    </script>
</body>
</html>