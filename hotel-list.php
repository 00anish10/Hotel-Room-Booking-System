<?php
include 'connection.php';

$filtered_hotels = [];

try {
    if (isset($_POST['query'])) {
        $search_query = $_POST['query'];
        $sql = "SELECT * FROM hotels WHERE hotel_name LIKE ? OR hotel_address LIKE ?";
        $stmt = $conn->prepare($sql);
        $search_pattern = "%$search_query%";
        $stmt->bind_param("ss", $search_pattern, $search_pattern);
    } else {
        $sql = "SELECT * FROM hotels";
        $stmt = $conn->prepare($sql);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    while ($row_hotel = $result->fetch_assoc()) {
        $hotel_id = $row_hotel['hotel_id'];

        // Fetch room statistics
        $sql_rooms = "
            SELECT 
                SUM(CASE WHEN availability = 'available' THEN quantity ELSE 0 END) AS available_rooms,
                SUM(CASE WHEN availability != 'available' THEN quantity ELSE 0 END) AS booked_rooms,
                SUM(quantity) AS total_rooms
            FROM rooms WHERE hotel_id = ?";
        $stmt_rooms = $conn->prepare($sql_rooms);
        $stmt_rooms->bind_param("i", $hotel_id);
        $stmt_rooms->execute();
        $rooms_data = $stmt_rooms->get_result()->fetch_assoc();

        $row_hotel['total_rooms'] = $rooms_data['total_rooms'] ?? 0;

        $filtered_hotels[] = $row_hotel;
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Manage Hotels</title>
    <link rel="stylesheet" href="./css/dashboard.css">
    <style>
        button {
            padding: 8px 10px !important;
            cursor: pointer;
            background: linear-gradient(to top, #7969c7, #2b3454);
            color: #f9f9f9 !important;
            border: none;
        }

        .button1 {
            padding: 8px 10px !important;
            cursor: pointer;
            background: linear-gradient(to top, #7969c7, #f00);
            border: none;
            color: #f9f9f9 !important;
        }

        .action {
            display: flex;
            column-gap: 10px;
            border: none;
            justify-content: center;
        }

        input {
            padding: 8px 20px;
            border: 1px solid #7969c7;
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
                <h2>Hotel Lists</h2>
                <a href="dashboard.php"><button>Back</button></a>
            </div>
            <div class="more--details">

                <table border="1px" style="border-collapse: collapse; width: 100%">
                    <thead>
                        <tr>
                            <th>Hotel ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Contact</th>
                            <th>Location</th>
                            <th>Total Rooms</th>
                            <th>Action</th>
                        </tr>

                    </thead>
                    <tbody>
                        <?php foreach ($filtered_hotels as $hotel): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($hotel['hotel_id']); ?></td>
                                <td>
                                    <a href="book.php?hotel_id=<?php echo htmlspecialchars($hotel['hotel_id']); ?>">
                                        <?php echo htmlspecialchars($hotel['hotel_name']); ?>
                                    </a>
                                </td>
                                <td><?php echo htmlspecialchars($hotel['hotel_email']); ?></td>
                                <td><?php echo htmlspecialchars($hotel['hotel_contact']); ?></td>
                                <td><?php echo htmlspecialchars($hotel['hotel_address']); ?></td>
                                <td><?php echo htmlspecialchars($hotel['total_rooms']); ?></td>
                                <td class="action">
                                    <form action="hupdate.php" method="post">
                                        <input type="hidden" name="hotel_id"
                                            value="<?php echo htmlspecialchars($hotel['hotel_id']); ?>">
                                        <button type="submit" name="update">Edit</button>
                                    </form>
                                    <form action="delete.php" method="post">
                                        <input type="hidden" name="hotel_id"
                                            value="<?php echo htmlspecialchars($hotel['hotel_id']); ?>">
                                        <button class="button1" type="submit" name="delete"
                                            onclick="return confirm('Confirm delete?')">Delete</button>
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