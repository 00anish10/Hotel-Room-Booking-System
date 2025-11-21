<?php
session_start();
include 'connection.php';
include 'nav.php';
if (!isset($_SESSION['email'])) {
    header("location: login.php");
    exit;
}

$hotelName = $hotelLocation = $hotelEmail = $hotelContact = $description = '';
$services = $rooms = array();
$prices = array(); // Initialize prices array for room prices
$images = array();

if (isset($_GET['hotel_id'])) {
    $hotel_id = $_GET['hotel_id'];

    $sql = "SELECT * FROM hotels WHERE hotel_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $hotel_id);
        if (mysqli_stmt_execute($stmt)) {
            $result = mysqli_stmt_get_result($stmt);
            if ($row = mysqli_fetch_assoc($result)) {
                $hotelName = $row['hotel_name'];
                $hotelLocation = $row['hotel_address'];
                $hotelEmail = $row['hotel_email'];
                $hotelContact = $row['hotel_contact'];
                $description = $row['description'];
            }
        } else {
            echo "Error executing hotel query: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Error preparing hotel query: " . mysqli_error($conn);
    }

    // Fetch services
    $sql_services = "SELECT * FROM services WHERE hotel_id = ?";
    $stmt_services = mysqli_prepare($conn, $sql_services);
    if ($stmt_services) {
        mysqli_stmt_bind_param($stmt_services, "i", $hotel_id);
        if (mysqli_stmt_execute($stmt_services)) {
            $result_services = mysqli_stmt_get_result($stmt_services);
            while ($row_services = mysqli_fetch_assoc($result_services)) {
                $services[] = $row_services['service'];
            }
        } else {
            echo "Error executing services query: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt_services);
    } else {
        echo "Error preparing services query: " . mysqli_error($conn);
    }

    // Fetch rooms and prices
    $sql_rooms = "SELECT room_type, quantity, price FROM rooms WHERE hotel_id = ? AND availability = 'available'";
    $stmt_rooms = mysqli_prepare($conn, $sql_rooms);
    if ($stmt_rooms) {
        mysqli_stmt_bind_param($stmt_rooms, "i", $hotel_id);
        if (mysqli_stmt_execute($stmt_rooms)) {
            $result_rooms = mysqli_stmt_get_result($stmt_rooms);
            if (mysqli_num_rows($result_rooms) > 0) {
                while ($row_rooms = mysqli_fetch_assoc($result_rooms)) {
                    $rooms[$row_rooms['room_type']] = $row_rooms['quantity'];
                    $prices[$row_rooms['room_type']] = $row_rooms['price']; // Storing price for each room type
                }
            } else {
                echo "No rooms found for this hotel.";
            }
        } else {
            echo "Error executing rooms query: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt_rooms);
    } else {
        echo "Error preparing rooms query: " . mysqli_error($conn);
    }

    // Fetch images
    $sql_images = "SELECT image_name FROM hotel_images WHERE hotel_id = ?";
    $stmt_images = mysqli_prepare($conn, $sql_images);
    if ($stmt_images) {
        mysqli_stmt_bind_param($stmt_images, "i", $hotel_id);
        if (mysqli_stmt_execute($stmt_images)) {
            $result_images = mysqli_stmt_get_result($stmt_images);
            while ($row_images = mysqli_fetch_assoc($result_images)) {
                $images[] = "uploads/" . $row_images['image_name'];
            }
        } else {
            echo "Error executing image query: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt_images);
    } else {
        echo "Error preparing image query: " . mysqli_error($conn);
    }

} else {
    echo "Hotel ID not found in query string.";
}

if (isset($_SESSION['email'])) {
    $userEmail = $_SESSION['email'];
    $sql_user = "SELECT fullname, phone FROM users WHERE email = ?";
    $stmt_user = mysqli_prepare($conn, $sql_user);
    if ($stmt_user) {
        mysqli_stmt_bind_param($stmt_user, "s", $_SESSION['email']);
        if (mysqli_stmt_execute($stmt_user)) {
            $result_user = mysqli_stmt_get_result($stmt_user);
            if ($row_user = mysqli_fetch_assoc($result_user)) {
                $guestName = $row_user['fullname'];
                $contact = $row_user['phone'];
            } else {
                echo "User not found.";
                exit;
            }
        } else {
            echo "Error executing user query: " . mysqli_error($conn);
            exit;
        }
        mysqli_stmt_close($stmt_user);
    } else {
        echo "Error preparing user query: " . mysqli_error($conn);
        exit;
    }
} else {
    echo "User email not found in session.";
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Reservation</title>
    <link rel="stylesheet" href="./css/home.css">
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <style>
        .image {
            max-width: fit-content;
            height: 83vh;
            padding: 20px 50px;
            overflow: hidden;
        }

        .image img {
            width: 100%;
            height: 75vh;
            display: block;
            margin: 0 auto;
            object-fit: cover;

        }

        .slick-prev::before,
        .slick-next::before {
            content: none;
        }

        .lists {
            width: 50%;
            display: flex;
            flex-direction: column;
            row-gap: 10px;
        }

        .lists ul {
            display: flex;
            flex-direction: column;
            row-gap: 10px;
        }

        .list ul {
            display: flex;
            flex-wrap: wrap;
            column-gap: 40px;
            row-gap: 3px;
        }
    </style>
</head>

<body>
    <div class="image">
        <div class="carousel-container">
            <?php if (!empty($images)): ?>
                <div class="carousel">
                    <?php foreach ($images as $image): ?>
                        <div>
                            <a href="<?php echo $image; ?>">
                                <img src="<?php echo $image; ?>" alt="Hotel Image" loading="lazy">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <img src="./images/sunset-pool.jpg" alt="Default Image" loading="lazy">
            <?php endif; ?>
        </div>
    </div>

    <div class="section">
        <div class="hotel--info">
            <h2>
                <?php echo $hotelName; ?>
            </h2>
            <p><strong>Location:</strong>
                <?php echo $hotelLocation; ?>
            </p>
            <p><strong>Email:</strong>
                <?php echo $hotelEmail; ?>
            </p>
            <p><strong>Contact:</strong>
                <?php echo $hotelContact; ?>
            </p>
            <p class="paragraph1">
                <strong>Description:</strong>
                <?php echo "<br>" . $description; ?>
            </p>
            <div class="area">
                <div class="list">
                    <p><strong>Our Services</strong></p>
                    <ul>
                        <?php foreach ($services as $service): ?>
                            <li>
                                <?php echo $service; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div class="lists">
                    <p><strong>Rooms Available</strong></p>
                    <ul>
                        <?php
                        // Fetch and display room types and availability
                        foreach ($rooms as $roomType => $quantity) {
                            echo "<li>" . ucfirst($roomType) . ": " . $quantity . "</li>";
                        }
                        ?>
                    </ul>
                </div>
            </div>

        </div>
        <div class="booking">
            <form action="reservation.php" class="form--container" method="post">
                <div class="first--section">
                    <h2>Reservation</h2>
                </div>
                <hr />
                <div class="reservation">
                    <input type="hidden" name="hotel_id" value="<?php echo $hotel_id; ?>">
                    <input type="hidden" name="fullname" value="<?php echo $guestName; ?>">
                    <input type="hidden" name="contact" value="<?php echo $contact; ?>">
                    <input type="hidden" name="email" value="<?php echo isset($userEmail) ? $userEmail : ''; ?>">
                    <label for="check-in" class="reservation--label">Check-in:</label>
                    <input type="date" name="check-in" id="check-in" min="<?php echo date('Y-m-d'); ?>"
                        onchange="updatePriceAndOptions()" required>

                    <label for="check-out" class="reservation--label">Check-out:</label>
                    <input type="date" name="check-out" id="check-out" min="<?php echo date('Y-m-d'); ?>"
                        onchange="updatePriceAndOptions()" required>
                    <!-- Room Type Selection -->
                    <label for="room-type" class="reservation--label">Type of room:</label>
                    <select class="reservation--info" name="room-type" id="room-type"
                        onchange="updatePriceAndOptions()">
                        <option value="" disabled selected>Select type of room</option>
                        <?php foreach ($rooms as $roomType => $quantity): ?>
                            <option value="<?php echo $roomType; ?>" data-price="<?php echo $prices[$roomType]; ?>">
                                <?php echo ucfirst($roomType); ?> Room - Rs<?php echo $prices[$roomType]; ?> per night
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="bed-type" class="reservation--label">Bedding type:</label>
                    <select class="reservation--info" name="bed-type" id="bed-type">
                        <option value="" disabled selected>Select bedding type</option>
                        <option value="single">Single Bed</option>
                        <option value="double">Double Bed</option>
                        <option value="triple">Triple Bed</option>
                    </select>

                    <label for="number-of-room" class="reservation--label">Room Quantity:</label>
                    <select class="reservation--info" name="number-of-room" id="number-of-room"
                        onchange="updatePriceAndOptions()">
                        <option value="" disabled selected>Select room quantity</option>
                    </select>

                    <label for="guest">Guests:</label><br><br>
                    <label for="children" class="reservation--label">Children:</label>
                    <input type="number" name="children" id="children">

                    <label for="adult" class="reservation--label">Adult:</label>
                    <input type="number" name="adult" id="adult">


                    <label for="room-price" class="reservation--label">Price per night:</label>
                    <input type="text" name="total-price" id="room-price" class="reservation--info" readonly>
                    <input type="hidden" name="price-per-night" id="price-per-night">

                    <label for="payment">Payment Method:</label>
                    <select class="reservation--info" name="payment" id="payment" required>
                        <option value="" disabled selected>Select payment method</option>
                        <option value="cash">Cash</option>
                        <option value="khalti">Khalti</option>
                    </select>

                    <button type="submit" class="submit">Book Now</button>

                </div>
            </form>
        </div>
    </div>
</body>

<script>
    $(document).ready(function () {
        $('.carousel').slick({
            dots: true,
            arrows: true,
            prevArrow: '<button type="button" class="slick-prev"><i class="fas fa-chevron-left"></i></button>',
            nextArrow: '<button type="button" class="slick-next"><i class="fas fa-chevron-right"></i></button>',
            infinite: true,
            speed: 500,
            slidesToShow: 1,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 3000
        });
    });

    // Function to update price based on the selected room type and number of days
    function updatePriceAndOptions() {
        var roomTypeSelect = document.getElementById('room-type');
        var priceDisplay = document.getElementById('room-price');
        var priceInput = document.getElementById('price-per-night');
        var checkInDate = new Date(document.getElementById('check-in').value);
        var checkOutDate = new Date(document.getElementById('check-out').value);
        var numberOfRooms = parseInt(document.getElementById('number-of-room').value);

        // Get the selected room type and its price
        var selectedOption = roomTypeSelect.options[roomTypeSelect.selectedIndex];
        var pricePerNight = parseFloat(selectedOption.getAttribute('data-price'));

        // Calculate the number of days
        var oneDay = 24 * 60 * 60 * 1000; // hours*minutes*seconds*milliseconds
        var diffDays = Math.round(Math.abs((checkOutDate - checkInDate) / oneDay));

        if (diffDays === 0) {
            diffDays = 1;
        }

        var totalPrice = pricePerNight * diffDays * numberOfRooms;

        if (!isNaN(totalPrice)) {

            priceDisplay.value = 'Rs' + totalPrice.toFixed(2);
            priceInput.value = totalPrice.toFixed(2);
        } else {
            console.error('Invalid totalPrice:', totalPrice);
            priceDisplay.value = '0';
            priceInput.value = '0';
        }
    }

    document.getElementById('check-in').addEventListener('change', function () {
        var checkInDate = new Date(this.value);
        var checkOutInput = document.getElementById('check-out');
        checkOutInput.min = formatDate(new Date(checkInDate.setDate(checkInDate.getDate() + 1)));
    });

    function formatDate(date) {
        var day = date.getDate();
        var month = date.getMonth() + 1;
        var year = date.getFullYear();

        if (month < 10) {
            month = '0' + month;
        }
        if (day < 10) {
            day = '0' + day;
        }

        return year + '-' + month + '-' + day;
    }

    window.onload = function () {
        if (!sessionStorage.getItem('pageReloaded')) {
            sessionStorage.setItem('pageReloaded', 'true');
            location.reload();
        }
    };

    // Function to update room numbers based on the selected room type
    function updateRoomNumbers() {
        var roomType = document.getElementById('room-type').value;
        if (!roomType) {
            return;  // Exit early if no room type is selected
        }

        var maxRooms = <?php echo json_encode($rooms); ?>[roomType];

        var selectRoom = document.getElementById('number-of-room');
        selectRoom.innerHTML = ''; // Clear previous options

        for (var i = 1; i <= maxRooms; i++) {
            var option = document.createElement('option');
            option.value = i;
            option.textContent = i;
            selectRoom.appendChild(option);
        }
    }

    document.getElementById('room-type').addEventListener('change', function () {
        updateRoomNumbers();
        updatePriceAndOptions();  // You can also update the price immediately when room type changes
    });


</script>

</html>

<?php
include 'footer.php';
?>