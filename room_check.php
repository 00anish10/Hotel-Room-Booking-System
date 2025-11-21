<?php
include 'connection.php';

// Initialize variables
$rooms = [];
$availability_message = '';

// Fetch hotels to populate the dropdown
$sql_hotels = "SELECT hotel_id, hotel_name FROM hotels ORDER BY hotel_name";
$hotels_result = mysqli_query($conn, $sql_hotels);
$hotels = [];
if ($hotels_result) {
    while ($hotel = mysqli_fetch_assoc($hotels_result)) {
        $hotels[] = $hotel;
    }
}

// Fetch room types based on selected hotel
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['hotel_id'])) {
    $hotel_id = $_POST['hotel_id'];
    $sql_rooms = "SELECT * FROM rooms WHERE hotel_id = '$hotel_id' ORDER BY room_type";
    $rooms_result = mysqli_query($conn, $sql_rooms);
    $rooms = [];
    if ($rooms_result) {
        while ($room = mysqli_fetch_assoc($rooms_result)) {
            $rooms[] = $room;
        }
    }
}

// When user submits check availability form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['check_availability'])) {
    $hotel_id = $_POST['hotel_id'];
    $room_type = $_POST['room_type'];
    $check_in_date = $_POST['check_in_date'];
    $check_out_date = $_POST['check_out_date'];

    // Get the total quantity of rooms for the selected room type in the selected hotel
    $sql_room_quantity = "SELECT quantity FROM rooms WHERE hotel_id = '$hotel_id' AND room_type = '$room_type' LIMIT 1";
    $result_quantity = mysqli_query($conn, $sql_room_quantity);
    $room_quantity = 0;

    if ($result_quantity && mysqli_num_rows($result_quantity) > 0) {
        $room_quantity = mysqli_fetch_assoc($result_quantity)['quantity'];
    }

    // Query to check reservations that overlap with the selected dates for the same room type and hotel
    $sql_reserved_rooms = "
        SELECT SUM(room_number) AS reserved_count
        FROM reservations
        WHERE hotel_id = '$hotel_id' 
        AND room_type = '$room_type'
        AND (
            (check_in_date <= '$check_out_date' AND check_out_date >= '$check_in_date')
        )
        AND reservation_status = 'confirmed'
    ";

    $result_reserved = mysqli_query($conn, $sql_reserved_rooms);
    $reserved_count = 0;

    if ($result_reserved && mysqli_num_rows($result_reserved) > 0) {
        $reserved_count = mysqli_fetch_assoc($result_reserved)['reserved_count'];
    }

    // Calculate available rooms
    $available_rooms = $room_quantity - $reserved_count;

    // Show availability message
    if ($available_rooms > 0) {
        $availability_message = "Rooms available: $available_rooms";
    } else {
        $availability_message = "Sorry, no rooms available for these dates.";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Room Availability Check</title>
    <link rel="stylesheet" href="./css/dashboard.css">
    <style>
        .second--section {
            padding: 30px 55px;
            background-color: #f5f5f5;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        select,
        input {
            font-size: 16px;
            padding: 10px;
            background-color: #ffffff;
            border: 1px solid #7969c7;
            border-radius: 5px;
            outline: none;
            cursor: pointer;
            width: 100%;
        }

        button {
            padding: 12px 25px;
            cursor: pointer;
            background: linear-gradient(to top, #7969c7, #2b3454);
            color: #f9f9f9 !important;
            border: none;
            font-size: 16px;
            border-radius: 5px;
            width: 100%;
        }

        button:hover {
            background: linear-gradient(to top, #2b3454, #7969c7);
        }

        .message {
            margin-top: 20px;
            font-weight: bold;
            font-size: 18px;
            color: #333;
        }

        .form-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-container label {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        .room-availability {
            margin-top: 30px;
            padding: 15px;
            background-color: #e5f4ff;
            border-radius: 8px;
            border: 1px solid #add8e6;
        }

        .room-availability h3 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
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
            <h2>Check Room Availability</h2>
            <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="POST" class="form-container">
                <div>
                    <label for="hotel_id">Select Hotel:</label>
                    <select name="hotel_id" required onchange="this.form.submit()">
                        <option value="">Select Hotel</option>
                        <?php foreach ($hotels as $hotel): ?>
                            <option value="<?php echo $hotel['hotel_id']; ?>" <?php if (isset($hotel_id) && $hotel_id == $hotel['hotel_id'])
                                   echo 'selected'; ?>>
                                <?php echo $hotel['hotel_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php if (isset($hotel_id)): ?>
                    <div>
                        <label for="room_type">Select Room Type:</label>
                        <select name="room_type" required>
                            <option value="">Select Room Type</option>
                            <?php foreach ($rooms as $room): ?>
                                <option value="<?php echo $room['room_type']; ?>"><?php echo $room['room_type']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="check_in_date">Check-in Date:</label>
                        <input type="date" name="check_in_date" required>
                    </div>
                    <div>
                        <label for="check_out_date">Check-out Date:</label>
                        <input type="date" name="check_out_date" required>
                    </div>
                    <button type="submit" name="check_availability">Check Availability</button>
                <?php endif; ?>
            </form>

            <?php if (isset($availability_message)): ?>
                <div class="message">
                    <?php echo $availability_message; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="footer"></div>
</body>

</html>