<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input data
    $fullname = filter_var(trim($_POST['fullname']), FILTER_SANITIZE_STRING);
    $hotel_id = filter_var($_POST['hotel_id'], FILTER_VALIDATE_INT);
    $contact = filter_var(trim($_POST['contact']), FILTER_SANITIZE_STRING);
    $userEmail = isset($_SESSION['email']) ? filter_var($_SESSION['email'], FILTER_SANITIZE_EMAIL) : filter_var($_POST['email'], FILTER_SANITIZE_EMAIL); // get email from session or form
    $roomType = filter_var($_POST['room-type'], FILTER_SANITIZE_STRING);
    $bedType = filter_var($_POST['bed-type'], FILTER_SANITIZE_STRING);
    $roomNumber = filter_var($_POST['number-of-room'], FILTER_VALIDATE_INT);
    $children = filter_var($_POST['children'], FILTER_VALIDATE_INT);
    $adult = filter_var($_POST['adult'], FILTER_VALIDATE_INT);
    $checkIn = filter_var($_POST['check-in'], FILTER_SANITIZE_STRING);
    $checkOut = filter_var($_POST['check-out'], FILTER_SANITIZE_STRING); // Ensure check-out date is sanitized
    $totalPrice = filter_var($_POST['total-price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION); // clean price
    $paymentMethod = filter_var($_POST['payment'], FILTER_SANITIZE_STRING);

    // Ensure required fields are not empty or invalid
    if (!$fullname || !$hotel_id || !$contact || !$userEmail || !$roomType || !$bedType || !$roomNumber || !$adult || !$checkIn || !$checkOut || !$totalPrice || !$paymentMethod) {
        echo "<script>alert('Please fill in all required fields.'); window.history.back();</script>";
        exit;
    }

    if ($children === false || $children < 0) {
        // Show error: invalid number of children
        echo "<script>alert('Please enter a valid number of children.'); window.history.back();</script>";
        exit;
    }

    // Calculate total number of guests
    $totalGuests = $children + $adult;

    // Insert reservation data into the database
    // MODIFIED: Removed explicit ID field to let auto-increment handle it
    $sql_reservation = "INSERT INTO reservations 
        (guest_name, hotel_id, email, contact_information, guests_num, room_number, room_type, bed_type, check_in_date, check_out_date, total_price, payment_method) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    // Prepare the statement
    if ($stmt_reservation = mysqli_prepare($conn, $sql_reservation)) {
        // Bind the parameters to the prepared statement
        mysqli_stmt_bind_param($stmt_reservation, "sississsssis", $fullname, $hotel_id, $userEmail, $contact, $totalGuests, $roomNumber, $roomType, $bedType, $checkIn, $checkOut, $totalPrice, $paymentMethod);

        // Try to execute the statement
        try {
            if (mysqli_stmt_execute($stmt_reservation)) {
                $reservation_id = mysqli_insert_id($conn); // Get the ID of the new reservation
                $_SESSION['reservation_id'] = $reservation_id;

                if ($paymentMethod === 'khalti') {
                    // Redirect to Khalti payment page
                    header("Location: ./payment/checkout.php?reservation_id=$reservation_id&amount=$totalPrice");
                    exit;
                } else {
                    // Proceed with cash booking confirmation
                    echo "<script>
                        alert('Your form has been submitted! Please pay in cash at the hotel.');
                        window.location.href = 'landing.php'; 
                    </script>";
                    exit;
                }
            } else {
                // Log the error and show a generic error message to the user
                error_log("Error adding reservation: " . mysqli_error($conn));
                echo "<script>
                    alert('An error occurred while processing your reservation. Please try again later.');
                    window.history.back();
                </script>";
            }
        } catch (mysqli_sql_exception $e) {
            // Handle duplicate entry error specifically
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                error_log("Duplicate reservation attempt: " . $e->getMessage());
                echo "<script>
                    alert('It seems this reservation has already been processed. Please check your existing reservations or try again with different details.');
                    window.history.back();
                </script>";
            } else {
                // Handle other SQL exceptions
                error_log("SQL Error in reservation: " . $e->getMessage());
                echo "<script>
                    alert('A database error occurred. Please try again later.');
                    window.history.back();
                </script>";
            }
        }

        // Close the prepared statement
        mysqli_stmt_close($stmt_reservation);
    }
} else {
    // Handle the case where the form wasn't submitted properly
    echo "<script>alert('Form not submitted properly. Please try again.'); window.history.back();</script>";
}
?>