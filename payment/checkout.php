<?php
session_start();
include '../connection.php';

// Initialize variables
$amount = $hotelName = $roomType = $name = $email = $phone = "";

if (isset($_GET['reservation_id'])) {
    $reservation_id = intval($_GET['reservation_id']);

    // Fetch reservation details from the database
    $sql = "SELECT r.total_price, h.hotel_name, r.room_type, r.guest_name, r.email, r.contact_information
            FROM reservations r
            JOIN hotels h ON r.hotel_id = h.hotel_id
            WHERE r.reservation_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $reservation_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $amount, $hotelName, $roomType, $name, $email, $phone);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
} else {
    // Fallback to GET values if they exist
    $amount = $_GET['amount'] ?? '';
    $name = $_GET['name'] ?? '';
    $email = $_GET['email'] ?? '';
    $phone = $_GET['phone'] ?? '';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Khalti Payment</title>

    <!-- bootstrap css -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="m-4">
    <?php
    if (isset($_SESSION['transaction_msg'])) {
        echo $_SESSION['transaction_msg'];
        unset($_SESSION['transaction_msg']);
    }

    if (isset($_SESSION['validate_msg'])) {
        echo $_SESSION['validate_msg'];
        unset($_SESSION['validate_msg']);
    }
    ?>
    <h1 class="text-center">Khalti Payment Integration</h1>
    <div class="d-flex justify-content-center mt-3">
        <? echo $amount; ?>
        <form class="row g-3 w-50 mt-4" action="payment-request.php" method="POST">
            <label for="">Product Details:</label>
            <div class="col-md-6">
                <label for="inputAmount4" class="form-label">Amount</label>
                <input type="text" class="form-control" id="inputAmount4" name="inputAmount4"
                    value="<?= htmlspecialchars($amount) ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="hotelname" class="form-label">Hotel Name</label>
                <input type="text" class="form-control" id="inputPurchasedOrderId4" name="inputPurchasedOrderId4"
                    value="<?= htmlspecialchars($hotelName) ?>" readonly>
            </div>
            <div class="col-12">
                <label for="inputPurchasedOrderName" class="form-label">Room Type</label>
                <input type="text" class="form-control" id="inputPurchasedOrderName" name="inputPurchasedOrderName"
                    value="<?= htmlspecialchars($roomType) ?>" readonly>
            </div>
            <label for="">Customer Details:</label>
            <div class="col-12">
                <label for="inputName" class="form-label">Name</label>
                <input type="text" class="form-control" id="inputName" name="inputName"
                    value="<?= htmlspecialchars($name) ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="inputEmail" class="form-label">Email</label>
                <input type="text" class="form-control" id="inputEmail" name="inputEmail"
                    value="<?= htmlspecialchars($email) ?>" readonly>
            </div>
            <div class="col-md-6">
                <label for="inputPhone" class="form-label">Phone</label>
                <input type="text" class="form-control" id="inputPhone" name="inputPhone"
                    value="<?= htmlspecialchars($phone) ?>" readonly>
            </div>
            <div class="col-12">
                <button type="submit" name="submit" class="btn btn-primary">Pay with Khalti</button>
            </div>
        </form>
    </div>
</body>

</html>