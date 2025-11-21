<?php
include 'connection.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$loggedInEmail = isset($_SESSION['email']) ? $_SESSION['email'] : null;
$guestName = '';
$profileImagePath = '';

// If user is logged in, retrieve user details
if ($loggedInEmail && isset($conn)) {
    // Prepare SQL statements for checking admin and regular user status
    $sql_admin = "SELECT fullname, email, images FROM admins WHERE email = ?";
    $sql_user = "SELECT fullname, email, images FROM users WHERE email = ?";
    $stmt_admin = mysqli_prepare($conn, $sql_admin);
    $stmt_user = mysqli_prepare($conn, $sql_user);

    if ($stmt_admin && $stmt_user) {
        mysqli_stmt_bind_param($stmt_admin, "s", $loggedInEmail);
        mysqli_stmt_bind_param($stmt_user, "s", $loggedInEmail);

        mysqli_stmt_execute($stmt_admin);
        $result_admin = mysqli_stmt_get_result($stmt_admin);

        if ($row_admin = mysqli_fetch_assoc($result_admin)) {
            $guestName = $row_admin['fullname'];
            $profileImagePath = $row_admin['images'];
        } else {
            mysqli_stmt_execute($stmt_user);
            $result_user = mysqli_stmt_get_result($stmt_user);

            if ($row_user = mysqli_fetch_assoc($result_user)) {
                $guestName = $row_user['fullname'];
                $profileImagePath = $row_user['images'];
            }
        }
        mysqli_stmt_close($stmt_admin);
        mysqli_stmt_close($stmt_user);
    } else {
        error_log("Error: Unable to prepare SQL statements.");
        exit();
    }
}

// Function to generate profile picture initials
function generateProfilePicture($fullname)
{
    $names = explode(" ", $fullname);
    $firstInitial = strtoupper(substr($names[0], 0, 1));
    $lastInitial = isset($names[1]) ? strtoupper(substr($names[1], 0, 1)) : '';
    return $firstInitial . $lastInitial;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="./css/home.css">
    <style>
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: white;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 1;
        }

        .dropdown-content a {
            padding: 10px 20px;
            text-decoration: none;
            display: block;
            color: black;
        }

        .dropdown-content a:hover {
            background-color: #ddd;
        }

        .dropdown.visible .dropdown-content {
            display: block;
        }

        .default-profile-image {
            width: 50px;
            height: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #ccc;
            border-radius: 50%;
            font-weight: bold;
            color: white;
        }
    </style>
</head>

<body>
    <nav>
        <div class="navigation_bar">
            <div class="logo">
                <a href="landing.php"><img src="./images/logo3.png" alt="logo"></a>
            </div>
            <div class="menu">
                <ul>
                    <li><a href="landing.php">Home</a></li>
                    <li><a href="Aboutus.php">About Us</a></li>
                    <li><a href="hotellist.php">Hotels</a></li>
                    <li><a href="contact_us.php">Contact Us</a></li>
                </ul>
            </div>
            <div class="admin--profile">
                <?php if ($loggedInEmail): ?>
                    <div class="dropdown" onclick="toggleDropdown()">
                        <p><?php echo htmlspecialchars($guestName); ?></p>
                        <?php if (!empty($profileImagePath) && file_exists(__DIR__ . '/' . $profileImagePath)): ?>
                            <img src="<?php echo htmlspecialchars($profileImagePath); ?>" alt="Profile Picture">
                        <?php else: ?>
                            <div class="default-profile-image">
                                <?php echo htmlspecialchars(generateProfilePicture($guestName)); ?>
                            </div>
                        <?php endif; ?>
                        <div class="dropdown-content">
                            <a href="ubooking.php">Bookings</a>
                            <a href="notification.php">Notifications</a>
                            <a href="update.php">Update Profile</a>
                            <a href="payment.php">Payment History</a>
                            <a href="logout.php" onclick="confirmLogout(event)">Log Out</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="login.php">Log In</a>
                    <a href="signup.php">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <script>
        function confirmLogout(event) {
            if (!confirm("Are you sure you want to logout?")) {
                event.preventDefault();
            }
        }

        function toggleDropdown() {
            const dropdown = document.querySelector('.dropdown');
            dropdown.classList.toggle('visible');
        }
    </script>
</body>

</html>