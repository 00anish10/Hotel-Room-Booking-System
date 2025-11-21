<?php
session_start();
include 'connection.php';
include 'nav.php';

$user_email = $_SESSION['email']; // Ensure this matches your login session setup

$query = "
    SELECT p.khalti_token, p.amount, p.status, p.created_at
    FROM payments p
    JOIN reservations r ON p.reservation_id = r.reservation_id
    WHERE r.email = ?
    ORDER BY p.created_at DESC
";

$stmt = $conn->prepare($query);
$stmt->bind_param('s', $user_email);
$stmt->execute();
$result = $stmt->get_result();
$payments = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment History</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Remove margin and padding from body and html */
        body,
        html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }

        h1 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            text-align: left;
        }

        .table th,
        .table td {
            padding: 12px;
            border: 1px solid #ddd;
        }

        .table th {
            background-color: #333;
            color: #fff;
        }

        .table td {
            background-color: #f9f9f9;
        }

        .table tr:nth-child(even) td {
            background-color: #f1f1f1;
        }

        .table td {
            font-size: 14px;
            color: #555;
        }

        .alert {
            text-align: center;
            padding: 10px;
            background-color: #f8d7da;
            color: #721c24;
            border-radius: 5px;
        }

        .btn {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            text-align: center;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .text-center {
            text-align: center;
        }

        .mt-4 {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <h1>Your Payment History</h1>

    <div class="container">
        <?php if (count($payments) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Khalti Token</th>
                        <th>Amount (Rs)</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $index => $payment): ?>
                        <tr>
                            <td><?= $index + 1; ?></td>
                            <td><?= htmlspecialchars($payment['khalti_token'] ?? '') ?></td>
                            <td><?= number_format($payment['amount'] / 100, 2); ?></td>
                            <td><?= htmlspecialchars($payment['status'] ?? '') ?></td>
                            <td><?= date("Y-m-d H:i", strtotime($payment['created_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert">No payment records found.</div>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="landing.php" class="btn">Back to Home</a>
        </div>
    </div>
</body>

</html>