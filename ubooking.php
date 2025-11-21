<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'connection.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$loggedInEmail = $_SESSION['email'];

$sql = "SELECT r.*, h.hotel_name, h.hotel_address, r.reservation_status 
        FROM reservations r
        INNER JOIN hotels h ON r.hotel_id = h.hotel_id 
        WHERE r.email = ? 
        ORDER BY CASE WHEN r.reservation_status = 'pending' THEN 0 ELSE 1 END, r.reservation_status ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $loggedInEmail);
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    echo "Error fetching reservations.";
    exit();
}

$reservations = [];
while ($row = $result->fetch_assoc()) {
    $reservations[] = $row;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Booking Manage</title>
    <link rel="stylesheet" href="./css/dashboard.css">
    <style>
        /* Your existing CSS for styling */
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

        .second--section {
            padding: 55px;
            display: flex;
            flex-direction: column;
            row-gap: 30px;
        }

        .more--details {
            display: flex;
            flex-direction: column;
            row-gap: 20px;
        }

        .button1 {
            padding: 9px 25px !important;
            cursor: pointer;
            background: linear-gradient(to top, #7969c7, #f00);
            border: none;
            color: #f9f9f9 !important;
        }

        .action {
            display: flex;
            justify-content: space-around;
            border: none;
        }

        form {
            display: flex;
            column-gap: 20px;
            align-items: center;
        }

        .cancelled-button {
            background-color: #ddd;
            cursor: not-allowed;
        }
    </style>
</head>

<body>
    <!-- heading -->
    <?php
    include 'nav.php';
    ?>

    <div class="dashboard">
        <div class="second--section">
            <div class="info">
                <h2>Booking Details...</h2>
                <a href="dashboard.php"><button>Back</button></a>
            </div>
            <div class="search">
                <form action="#" id="searchForm" onsubmit="return true;">
                    <input type="search" placeholder="search here" name="search" />
                    <button type="submit" onclick="searchTable()">search</button>
                </form>
            </div>
            <div class="more--details">

                <table border="1px" style="border-collapse: collapse; width: 100%">
                    <thead>
                        <tr>
                            <!-- <th rowspan="2">Booking id</th> -->
                            <th rowspan="2">Date/Time</th>
                            <th colspan="4">Guests</th>
                            <th colspan="2">Date</th>
                            <th colspan="2">Room</th>
                            <th rowspan="2">Hotel Name</th>
                            <th rowspan="2" colspan="2">Action</th>
                        </tr>
                        <tr>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Guest count</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Room type</th>
                            <th>Room quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reservations as $info): ?>
                            <tr>
                                <!-- Table data -->
                                <!-- <td><?php echo $info['reservation_id']; ?></td> -->
                                <td><?php echo $info['booking_date']; ?></td>
                                <td><?php echo $info['guest_name']; ?></td>
                                <td><?php echo $info['contact_information']; ?></td>
                                <td><?php echo $info['email']; ?></td>
                                <td><?php echo $info['guests_num']; ?></td>
                                <td><?php echo $info['check_in_date']; ?></td>
                                <td><?php echo $info['check_out_date']; ?></td>
                                <td><?php echo $info['room_type']; ?></td>
                                <td><?php echo $info['room_number']; ?></td>
                                <td>
                                    <a href="book.php?hotel_id=<?php echo $info['hotel_id']; ?>">
                                        <?php echo $info['hotel_name']; ?>
                                    </a>
                                </td>
                                <td class="action">
                                    <?php if ($info['reservation_status'] == 'pending'): ?>
                                        <!-- Only show the cancel button if the status is pending -->
                                        <form action="cancel.php" method="POST" onsubmit="return confirmCancellation();">
                                            <input type="hidden" name="reservation_id"
                                                value="<?php echo $info['reservation_id']; ?>">
                                            <button type="submit" name="declined" class="button1">Cancel</button>
                                        </form>
                                    <?php else: ?>
                                        <!-- Disable button and show 'Cancelled' for non-pending reservations -->
                                        <button type="button" disabled class="cancelled-button">
                                            <?php echo ucfirst($info['reservation_status']); ?>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // JavaScript to prompt for cancellation confirmation
        function confirmCancellation() {
            return confirm("Are you sure you want to cancel this reservation?");
        }
    </script>

</body>

</html>
<?php
include 'footer.php';
?>