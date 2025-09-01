<?php
// index.php
require 'classes/db1.php';
session_start();

// Get current date for registration validation
$current_date = date('Y-m-d');

// Get all event types
$event_types = mysqli_query($conn, "SELECT * FROM event_type");

// Get all active events (registration date not ended)
$all_events = mysqli_query($conn, "SELECT e.*, ei.Date, et.type_title 
                                  FROM events e
                                  INNER JOIN event_info ei ON e.event_id = ei.event_id
                                  INNER JOIN event_type et ON e.type_id = et.type_id
                                  WHERE ei.Date >= '$current_date'
                                  ORDER BY et.type_title, e.event_title");
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Sahyadri Event Management</title>
    <?php require 'utils/styles.php'; ?>
    <style>
    /* General Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .content {
            padding: 20px;
        }

        h1 {
            margin-bottom: 20px;
        }

        /* Card Container Styling */
        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        /* Image Styling */
        .card img {
            width: 100%;
            height: 200px; /* Fixed height for consistent image size */
            object-fit: cover; /* Ensures images fit within the container without distortion */
        }

        /* Card Body Styling */
        .card-body {
            padding: 15px;
            text-align: center;
        }

        .card-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .card-text {
            font-size: 14px;
            color: #555;
            margin-bottom: 15px;
        }

        .btn-info {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .btn-info:hover {
            background-color: #0056b3;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .card img {
                height: 150px; /* Adjust image height for smaller screens */
            }

            .card-title {
                font-size: 18px;
            }

            .card-text {
                font-size: 12px;
            }

            .btn-info {
                padding: 8px 16px;
            }
        }
        </style>
</head>
<body>
    <?php require 'utils/header2.php'; ?>
    
    <div class="content"><!-- Main content holder -->
        <div class="container">
            <h1 class="text-center" style="color: #000080; font-size: 42px; font-weight: bold;">EXPLORE EVENT CATEGORIES</h1>
            <hr>

            <div class="row">
                <?php
                // Fetch all event types and display them with images and messages
                while ($type = mysqli_fetch_array($event_types)) {
                    // Map type IDs to corresponding image paths and messages
                    $type_images = [
                        1 => ['path' => 'images/technical.jpg', 'message' => 'Boost your technical skills by joining our diverse technical events!'],
                        2 => ['path' => 'images/gaming.jpg', 'message' => 'Showcase your gaming prowess in our thrilling gaming events!'],
                        3 => ['path' => 'images/onstage.jpg', 'message' => 'Shine on stage by participating in our vibrant on-stage events!'],
                        4 => ['path' => 'images/offstage.jpg', 'message' => 'Unleash your creativity in our engaging off-stage events!'],
                        5 => ['path' => 'images/iotworkshop.png', 'message' => 'Dive into the future with our cutting-edge IoT workshops!'],
                        6 => ['path' => 'images/codeworkshop.jpeg', 'message' => 'Enhance your coding expertise in our interactive coding workshops!'],
                        7 => ['path' => 'images/sportcategory.jpg', 'message' => 'Bring out your best game in our exciting sports events!']
                    ];

                    // Get image and message for the current type
                    $image = $type_images[$type['type_id']]['path'] ?? 'images/default.jpg';
                    $message = $type_images[$type['type_id']]['message'] ?? 'Discover exciting events in this category!';
                ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="<?php echo $image; ?>" class="card-img-top img-responsive" alt="<?php echo htmlspecialchars($type['type_title']); ?>">
                            <div class="card-body">
                                <h5 class="card-title" style="color: #003300; font-weight: bold;"><?php echo htmlspecialchars($type['type_title']); ?></h5>
                                <p class="card-text"><?php echo $message; ?></p>
                                <a href="events.php?id=<?php echo $type['type_id']; ?>" class="btn btn-info">View Events</a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    
    <?php require 'utils/footer.php'; ?>
</body>
</html>

<?php
// events.php
require 'classes/db1.php';


$type_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$current_date = date('Y-m-d');

// Get events of specific type that haven't ended
$result = mysqli_query($conn, "SELECT e.*, ef.Date, ef.time, ef.location,
                                     s.st_name, s.st_phone, 
                                     st.name, st.phone,
                                     et.type_title
                              FROM events e
                              INNER JOIN event_info ef ON e.event_id = ef.event_id
                              INNER JOIN student_coordinator s ON e.event_id = s.event_id
                              INNER JOIN staff_coordinator st ON e.event_id = st.event_id
                              INNER JOIN event_type et ON e.type_id = et.type_id
                              WHERE e.type_id = $type_id AND ef.Date >= '$current_date'");
?>
