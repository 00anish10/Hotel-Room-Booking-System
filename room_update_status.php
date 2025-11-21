<?php
include 'connection.php';

// Start session to use session variables for passing messages
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['room_id']) && isset($_POST['availability'])) {
    // Get the form data
    $room_id = mysqli_real_escape_string($conn, $_POST['room_id']);
    $availability = mysqli_real_escape_string($conn, $_POST['availability']); // Ensure safe input

    // Update the availability of the room in the database
    $sql = "UPDATE rooms SET availability = '$availability' WHERE room_id = $room_id";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        // Set a success message in session to show on the next page
        $_SESSION['success_message'] = "Room availability updated successfully!";

        // Redirect to rooms.php after successful update
        header("Location: rooms.php");
        exit();
    } else {
        // Error handling if the update fails
        $_SESSION['error_message'] = "Error updating room status: " . mysqli_error($conn);
        header("Location: rooms.php"); // Or the same page where the user is currently
        exit();
    }
}

mysqli_close($conn);
?>