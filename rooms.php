<?php
include 'connection.php';

// Start session to use session variables for passing messages
session_start();

// Handle the form submission to update availability
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit'])) {
    // Get the form data
    $room_id = $_POST['room_id'];
    $availability = $_POST['availability'];

    // Sanitize and validate input to prevent SQL injection
    $room_id = mysqli_real_escape_string($conn, $room_id);
    $availability = mysqli_real_escape_string($conn, $availability);

    // Update room availability directly
    $sql = "UPDATE rooms SET availability = '$availability' WHERE room_id = $room_id";

    if (mysqli_query($conn, $sql)) {
        // Set a success message in session
        $_SESSION['success_message'] = "Room availability updated successfully!";
    } else {
        // Error handling if the update fails
        $_SESSION['error_message'] = "Error updating room status: " . mysqli_error($conn);
    }

    // Redirect back to the same page to avoid resubmitting the form
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch rooms to display on the page
$sql = "
    SELECT 
        rooms.*, 
        rooms.quantity - rooms.rooms_booked AS available_quantity 
    FROM rooms 
    ORDER BY CASE WHEN availability = 'available' THEN 0 ELSE 1 END, room_id ASC
";
$result = mysqli_query($conn, $sql);
$rooms = [];

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rooms[] = $row;
    }
} else {
    $_SESSION['error_message'] = "Error fetching rooms: " . mysqli_error($conn);
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Room Details</title>
    <link rel="stylesheet" href="./css/dashboard.css">
    <style>
        .second--section {
            padding: 20px 55px;
        }

        select {
            font-size: 16px;
            padding: 9px 13px;
            background-color: #f9f9f9;
            border: 1px solid #7969c7;
            border-radius: 5px;
            outline: none;
            cursor: pointer;
        }

        button {
            padding: 8px 25px !important;
            padding-top: 20px;
            cursor: pointer;
            background: linear-gradient(to top, #7969c7, #2b3454);
            color: #f9f9f9 !important;
            border: none;
        }

        input {
            padding: 8px 20px;
            border: 1px solid #7969c7;
        }

        .more--details {
            display: flex;
            flex-direction: column;
            row-gap: 20px;
        }

        form {
            display: flex;
            column-gap: 20px;
        }
    </style>
</head>

<body>
    <!-- heading -->
    <?php include 'dashhead.php'; ?>

    <div class="dashboard">
        <!-- Sidebar Section -->
        <?php include 'sidebar.php'; ?>

        <!-- reservation details -->
        <div class="second--section">
            <div class="part">
                <h2>Room Details</h2>
                <a href="dashboard.php"><button>Back</button></a>
            </div>
            <div class="more--details">
                <!-- Display Success or Error Messages -->
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div style="color: green;"><?php echo $_SESSION['success_message']; ?></div>
                    <?php unset($_SESSION['success_message']); ?>
                <?php elseif (isset($_SESSION['error_message'])): ?>
                    <div style="color: red;"><?php echo $_SESSION['error_message']; ?></div>
                    <?php unset($_SESSION['error_message']); ?>
                <?php endif; ?>

                <table border="1px" style="border-collapse: collapse; width: 100%">
                    <thead>
                        <tr>
                            <th>Room Id</th>
                            <th>Hotel Id</th>
                            <th>Room Type</th>
                            <th>Room Quantity</th>

                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rooms as $row): ?>
                            <tr>
                                <td><?php echo $row['room_id']; ?></td>
                                <td><?php echo $row['hotel_id']; ?></td>
                                <td><?php echo $row['room_type']; ?></td>
                                <td><?php echo $row['quantity']; ?></td>

                                <td>
                                    <form action="rooms.php" method="POST">
                                        <input type="hidden" name="room_id" value="<?php echo $row['room_id']; ?>">
                                        <select name="availability">
                                            <option value="available" <?php if ($row['availability'] == "available")
                                                echo 'selected'; ?>>Available</option>
                                            <option value="booked" <?php if ($row['availability'] == "booked")
                                                echo 'selected'; ?>>Booked</option>
                                            <option value="not in service" <?php if ($row['availability'] == "not in service")
                                                echo 'selected'; ?>>Not in service</option>
                                        </select>
                                        <button type="submit" name="submit">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="footer"></div>
</body>

</html>