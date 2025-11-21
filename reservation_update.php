<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize and validate POST inputs
    $reservation_id = filter_input(INPUT_POST, 'reservation_id', FILTER_VALIDATE_INT);
    $reservation_status = filter_input(INPUT_POST, 'reservation_status', FILTER_SANITIZE_STRING);

    if (!$reservation_id || !$reservation_status) {
        echo "<script>alert('Invalid input. Please try again.'); window.location='bookingmanage.php';</script>";
        exit;
    }

    // If the requested status is "Confirmed"
    if ($reservation_status === "Confirmed") {
        // Retrieve reservation details
        $reservation_query = "SELECT room_number, room_type, check_in_date, check_out_date 
                              FROM reservations 
                              WHERE reservation_id = ?";
        $stmt_reservation = $conn->prepare($reservation_query);
        $stmt_reservation->bind_param("i", $reservation_id);
        $stmt_reservation->execute();
        $reservation_result = $stmt_reservation->get_result();

        if ($reservation_result && $reservation_result->num_rows > 0) {
            $reservation_data = $reservation_result->fetch_assoc();
            $requested_room_number = $reservation_data["room_number"];
            $room_type = $reservation_data["room_type"];
            $check_in_date = $reservation_data["check_in_date"];
            $check_out_date = $reservation_data["check_out_date"];
        } else {
            echo "<script>alert('Reservation details not found.'); window.location='bookingmanage.php';</script>";
            exit;
        }

        // Retrieve room availability details
        $room_query = "SELECT quantity, rooms_booked 
                       FROM rooms 
                       WHERE room_type = ?";
        $stmt_room = $conn->prepare($room_query);
        $stmt_room->bind_param("s", $room_type);
        $stmt_room->execute();
        $room_result = $stmt_room->get_result();

        if ($room_result && $room_result->num_rows > 0) {
            $room_data = $room_result->fetch_assoc();
            $available_room_quantity = $room_data["quantity"] - $room_data["rooms_booked"];

            if ($requested_room_number > $available_room_quantity) {
                echo "<script>alert('Requested room quantity exceeds available room quantity. Status update to Confirmed failed.'); window.location='bookingmanage.php';</script>";
                exit;
            }
        } else {
            echo "<script>alert('Room details not found.'); window.location='bookingmanage.php';</script>";
            exit;
        }

        // Check for date collisions
        $collision_query = "SELECT check_in_date, check_out_date 
                            FROM reservations 
                            WHERE room_number = ? 
                              AND reservation_status = 'Confirmed' 
                              AND (
                                  (? BETWEEN check_in_date AND check_out_date) 
                                  OR (? BETWEEN check_in_date AND check_out_date) 
                                  OR (check_in_date BETWEEN ? AND ?)
                              )";
        $stmt_collision = $conn->prepare($collision_query);
        $stmt_collision->bind_param(
            "issss",
            $requested_room_number,
            $check_in_date,
            $check_out_date,
            $check_in_date,
            $check_out_date
        );
        $stmt_collision->execute();
        $collision_result = $stmt_collision->get_result();

        if ($collision_result && $collision_result->num_rows > 0) {
            echo "<script>alert('The booking dates collide with an existing reservation. Status update to Confirmed failed.'); window.location='bookingmanage.php';</script>";
            exit;
        }
    }

    // Update the reservation status
    $update_sql = "UPDATE reservations 
                   SET reservation_status = ? 
                   WHERE reservation_id = ?";
    $stmt_update = $conn->prepare($update_sql);
    $stmt_update->bind_param("si", $reservation_status, $reservation_id);

    if ($stmt_update->execute()) {
        echo "<script>alert('Entry updated successfully!'); window.location='bookingmanage.php';</script>";
    } else {
        error_log("Error updating reservation: " . $conn->error);
        echo "<script>alert('An error occurred while updating the reservation. Please try again later.'); window.location='bookingmanage.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location='bookingmanage.php';</script>";
}
?>