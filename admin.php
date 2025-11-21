<?php
include 'connection.php';

// Fetch admins from the database
$sql = "SELECT * FROM admins";
$result = mysqli_query($conn, $sql);

if (!$result) {
  die("Error executing query: " . mysqli_error($conn)); // Debugging query error
}

$admins = [];
while ($row = mysqli_fetch_assoc($result)) {
  $admins[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admins</title>
  <link rel="stylesheet" href="./css/dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
  <style>
    body {
      font-family: Arial, sans-serif;
    }

    button {
      padding: 8px 15px;
      cursor: pointer;
      background: linear-gradient(to top, #7969c7, #2b3454);
      border: none;
      border-radius: 5px;
      transition: background 0.3s ease;
    }

    .search a {
      color: #f9f9f9;
    }

    button:hover {
      background: linear-gradient(to bottom, #2b3454, #7969c7);
      color: #f9f9f9;
    }

    img {
      height: 50px;
      width: 50px;
      border-radius: 50%;
      object-fit: cover;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      margin: 20px 0;
    }

    th,
    td {
      border: 1px solid #ddd;
      text-align: center;
      padding: 10px;
    }

    th {
      background-color: #2b3454;
      color: #fff;
    }

    tr:nth-child(even) {
      background-color: #f9f9f9;
    }

    .actions a {
      margin-right: 10px;
      color: #ff8c00;
      text-decoration: none;
    }

    .actions a:hover {
      text-decoration: underline;
    }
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
          <h2>Admin Details</h2>
        </div>
        <div class="search">
          <button type="button"><a href="add_admin.php">Add Admin</a></button>
        </div>
      </div>
      <div class="more--details">
        <?php if (!empty($admins)): ?>
          <table>
            <thead>
              <tr>
                <th>Admin ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Contact</th>
                <th>Photo</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($admins as $admin): ?>
                <tr>
                  <td><?php echo htmlspecialchars($admin['admin_id']); ?></td>
                  <td><?php echo htmlspecialchars($admin['fullname']); ?></td>
                  <td><?php echo htmlspecialchars($admin['email']); ?></td>
                  <td><?php echo htmlspecialchars($admin['phone']); ?></td>
                  <td>
                    <?php if (!empty($admin['images']) && file_exists($admin['images'])): ?>
                      <img src="<?php echo htmlspecialchars($admin['images']); ?>" alt="Admin Image">
                    <?php else: ?>
                      <img src="default-avatar.png" alt="Default Image">
                    <?php endif; ?>
                  </td>
                  <td class="actions">
                    <!-- Edit link -->
                    <a href="edit_admin.php?id=<?php echo $admin['admin_id']; ?>">Edit</a>
                    <!-- Delete link -->
                    <a href="delete_admin.php?id=<?php echo $admin['admin_id']; ?>"
                      onclick="return confirm('Are you sure you want to delete this admin?')">Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table> s
        <?php else: ?>
          <p>No admins found.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="footer"></div>
</body>

</html>