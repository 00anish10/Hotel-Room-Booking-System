<?php
include 'connection.php';

if (isset($_GET['id'])) {
    $admin_id = $_GET['id'];

    // Delete admin from the database
    $sql = "DELETE FROM admins WHERE admin_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $admin_id);
    if (mysqli_stmt_execute($stmt)) {
        echo "Admin deleted successfully!";
        header("Location: admin.php"); // Redirect to the admins page
    } else {
        echo "Error deleting admin: " . mysqli_error($conn);
    }
}
?>