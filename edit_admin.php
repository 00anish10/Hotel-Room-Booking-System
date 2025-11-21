<?php
include 'connection.php';

if (isset($_GET['id'])) {
    $admin_id = $_GET['id'];

    // Fetch the admin data from the database
    $sql = "SELECT * FROM admins WHERE admin_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $admin_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $admin = mysqli_fetch_assoc($result);

    if (!$admin) {
        echo "Admin not found.";
        exit;
    }

    // Process the form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fullname = $_POST['fullname'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        // If password is set, hash it and update
        $password = isset($_POST['password']) ? password_hash($_POST['password'], PASSWORD_BCRYPT) : $admin['password'];

        // Handle the profile picture upload
        $image = $_FILES['image'];
        $imagePath = $admin['images']; // Keep the existing image by default

        if ($image['error'] === 0) {
            // Define the upload folder and generate a unique filename
            $uploadDir = 'uploads/';
            $imageName = uniqid('admin_', true) . '.' . pathinfo($image['name'], PATHINFO_EXTENSION);
            $imagePath = $uploadDir . $imageName;

            // Move the uploaded file to the uploads directory
            if (!move_uploaded_file($image['tmp_name'], $imagePath)) {
                echo "<script>alert('Error uploading image.');</script>";
            }
        }

        // Update the admin details in the database
        $update_sql = "UPDATE admins SET fullname = ?, email = ?, phone = ?, password = ?, images = ? WHERE admin_id = ?";
        $stmt = mysqli_prepare($conn, $update_sql);
        mysqli_stmt_bind_param($stmt, "sssssi", $fullname, $email, $phone, $password, $imagePath, $admin_id);
        if (mysqli_stmt_execute($stmt)) {
            echo "Admin updated successfully!";
            header("Location: admin.php"); // Redirect to the admins page
        } else {
            echo "Error updating admin: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Admin</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        .container {}
    </style>
</head>

<body>

    <!-- Include dashboard header -->
    <?php include 'dashhead.php'; ?>

    <div class="dashboard">
        <!-- Sidebar Section -->
        <?php include 'sidebar.php'; ?>

        <!-- Main Content Section -->
        <div class="second--section">
            <div class="heading">
                <div class="part">
                    <h2>Edit Admin</h2>
                </div>
            </div>

            <!-- Admin Form -->
            <form class="mainform" action="" method="POST" enctype="multipart/form-data">
                <div class="container">
                    <!-- Form Elements Section -->
                    <div class="elements">
                        <label for="fullname">Full Name</label><br>
                        <input type="text" name="fullname" value="<?php echo htmlspecialchars($admin['fullname']); ?>"
                            required>
                    </div>

                    <div class="elements">
                        <label for="email">Email</label><br>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>"
                            required>
                    </div>

                    <div class="elements">
                        <label for="phone">Phone Number</label><br>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($admin['phone']); ?>"
                            maxlength="15" required />
                    </div>

                    <div class="elements">
                        <label for="password">Password</label><br>
                        <input type="password" name="password" placeholder="Leave blank to keep current password">
                    </div>
                </div>

                <!-- Image Section -->
                <div class="divimages">
                    <label for="imageUpload">Profile Picture:</label><br>
                    <img src="<?php echo $admin['images'] ? $admin['images'] : 'default-avatar.png'; ?>"
                        alt="Admin Image" style="width: 100px; height: 100px;">
                    <input type="file" id="imageUpload" name="image" accept="image/*">
                </div>

                <hr>

                <!-- Submit Section -->
                <div class="submit">
                    <button type="submit">Update Admin</button>
                </div>
            </form>
        </div>
    </div>

    <div class="footer">
        <!-- Footer content -->
    </div>

</body>

</html>