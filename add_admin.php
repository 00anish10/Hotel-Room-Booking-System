<?php
// Include the necessary files for processing the form
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve the form data
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $plaintextPassword = $_POST['password']; // Plain text password for admin
    $phone = $_POST['phone'];

    // Handle the profile picture upload
    $image = $_FILES['image'];
    $imagePath = ''; // Initialize the image path variable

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

    // Insert the admin into the database
    $query = "INSERT INTO admins (fullname, email, password, phone, images) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $query);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssss", $fullname, $email, $plaintextPassword, $phone, $imagePath);
        mysqli_stmt_execute($stmt);
        echo "<script>alert('Admin added successfully!'); window.location='admin.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Admin</title>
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
                    <h2>Add New Admin</h2>
                </div>
            </div>

            <!-- Admin Form -->
            <form class="mainform" action="add_admin.php" method="POST" enctype="multipart/form-data">
                <div class="container">
                    <!-- Form Elements Section -->
                    <div class="elements">
                        <label for="fullname">Full Name</label><br>
                        <input type="text" name="fullname" required>
                    </div>

                    <div class="elements">
                        <label for="email">Email</label><br>
                        <input type="email" name="email" required>
                    </div>

                    <div class="elements">
                        <label for="password">Password</label><br>
                        <input type="password" name="password" required>
                    </div>

                    <div class="elements">
                        <label for="phone">Phone Number</label><br>
                        <input type="tel" name="phone" maxlength="15" required />
                    </div>
                </div>

                <!-- Image Section -->
                <div class="divimages">
                    <label for="imageUpload">Profile Picture:</label>
                    <input type="file" id="imageUpload" name="image" accept="image/*">
                </div>

                <hr>

                <!-- Submit Section -->
                <div class="submit">
                    <button type="submit">Save Admin</button>
                </div>
            </form>
        </div>
    </div>

    <div class="footer">
        <!-- Footer content -->
    </div>

</body>

</html>