<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve form input
    $email = trim($_POST['email']);
    $userLoginPassword = trim($_POST['password']);

    // Query to check both users and admins
    $query = "
        SELECT user_id AS id, password, fullname, 'user' AS type FROM users WHERE email = ? 
        UNION ALL 
        SELECT admin_id AS id, password, fullname, 'admin' AS type FROM admins WHERE email = ?
    ";

    // Prepare statement
    $stmt = mysqli_prepare($conn, $query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ss", $email, $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            $storedPassword = $row['password'];
            $userType = $row['type'];
            $fullName = $row['fullname']; // Retrieve full name

            // Extract the first name (assuming it's the first word of the full name)
            $firstName = strtok($fullName, ' ');

            // Verify the password based on user type
            if ($userType === 'user') {
                // User: Use password_verify to compare hashed password
                if (password_verify($userLoginPassword, $storedPassword)) {
                    $_SESSION['email'] = $email;
                    $_SESSION['firstName'] = $firstName; // Store first name in session
                    $redirectPage = 'landing.php';
                    echo "<script>alert('Login successful. Welcome, $firstName!!'); window.location='$redirectPage';</script>";
                    exit;
                } else {
                    $error_message = "Invalid email or password.";
                }
            } elseif ($userType === 'admin') {
                // Admin: Use password_verify to compare hashed password
                if (password_verify($userLoginPassword, $storedPassword)) {
                    $_SESSION['email'] = $email;
                    $_SESSION['firstName'] = $firstName; // Store first name in session
                    $redirectPage = 'dashboard.php';
                    echo "<script>alert('Login successful. Welcome Admin, $firstName!!'); window.location='$redirectPage';</script>";
                    exit;
                } else {
                    $error_message = "Invalid email or password.";
                }
            }
        } else {
            $error_message = "Invalid email or password.";
        }

        // Close the prepared statement
        mysqli_stmt_close($stmt);
    } else {
        error_log("Query preparation failed: " . mysqli_error($conn));
        $error_message = "An unexpected error occurred. Please try again.";
    }

    // Close database connection
    mysqli_close($conn);
} else {
    $error_message = "Invalid request method.";
}

// Include login page with error handling
include 'login.php';
?>