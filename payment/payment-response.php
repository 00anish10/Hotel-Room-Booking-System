<?php
session_start();
include '../connection.php';  // Adjust path as needed

// Get the pidx (payment ID) from the URL
$pidx = $_GET['pidx'] ?? null;

if ($pidx) {
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://a.khalti.com/api/v2/epayment/lookup/',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(['pidx' => $pidx]),
        CURLOPT_HTTPHEADER => array(
            'Authorization: key live_secret_key_68791341fdd94846a146f0457ff7b455',
            'Content-Type: application/json',
        ),
    ));

    $response = curl_exec($curl);
    curl_close($curl);

    if ($response) {
        $responseArray = json_decode($response, true);

        switch ($responseArray['status']) {
            case 'Completed':
                // Extract payment details
                $status = $responseArray['status'];
                $txn_id = $responseArray['transaction_id'];  // Fixed the typo
                $amount = $responseArray['total_amount'] / 100; // Convert paisa to NPR
                $khalti_token = $txn_id;
                $customer_name = $responseArray['customer_info']['name'];
                $customer_email = $responseArray['customer_info']['email'];
                $customer_phone = $responseArray['customer_info']['phone'];

                // Get reservation_id from session
                $reservation_id = $_SESSION['reservation_id'] ?? null;

                if (!$reservation_id) {
                    $_SESSION['transaction_msg'] = '<script>
                        Swal.fire({
                            icon: "error",
                            title: "Reservation not found in session.",
                            showConfirmButton: false,
                            timer: 2000
                        });
                    </script>';
                    header("Location: checkout.php");
                    exit();
                }

                // Insert into payments table
                $stmt = $conn->prepare("INSERT INTO payments (reservation_id, amount, khalti_token, status, created_at) VALUES (?, ?, ?, ?, NOW())");
                $stmt->bind_param('idss', $reservation_id, $amount, $khalti_token, $status);

                if ($stmt->execute()) {
                    // Update reservation status to 'Confirmed'
                    $updateStmt = $conn->prepare("UPDATE reservations SET reservation_status = 'Confirmed' WHERE reservation_id = ?");
                    $updateStmt->bind_param("i", $reservation_id);
                    $updateStmt->execute();

                    // Success message
                    $_SESSION['transaction_msg'] = '<script>
                        Swal.fire({
                            icon: "success",
                            title: "Transaction successful.",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    </script>';
                    header("Location: message.php");
                    exit();
                } else {
                    $_SESSION['transaction_msg'] = '<script>
                        Swal.fire({
                            icon: "error",
                            title: "Failed to store payment details.",
                            showConfirmButton: false,
                            timer: 2000
                        });
                    </script>';
                    header("Location: checkout.php");
                    exit();
                }

                break;

            case 'Expired':
            case 'User canceled':
            default:
                $_SESSION['transaction_msg'] = '<script>
                    Swal.fire({
                        icon: "error",
                        title: "Transaction failed or expired.",
                        showConfirmButton: false,
                        timer: 2000
                    });
                </script>';
                header("Location: checkout.php");
                exit();
        }
    }
} else {
    $_SESSION['transaction_msg'] = '<script>
        Swal.fire({
            icon: "error",
            title: "Invalid transaction request.",
            showConfirmButton: false,
            timer: 2000
        });
    </script>';
    header("Location: checkout.php");
    exit();
}

$conn->close();
?>