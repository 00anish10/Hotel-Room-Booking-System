<?php
// session_start();
include 'nav.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  // Process the form data
  $name = $_POST['name'];
  $email = $_POST['email'];
  $message = $_POST['message'];

  // Here, you can store the message in a database or send it via email

  // Success message after the form is submitted
  $successMessage = "Thank you for reaching out, $name. We will get back to you soon!";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <style>
    body {
      background-color: #f9f9f9;
    }

    header {
      background-color: #f0f0f0;
      text-align: center;
      padding-top: 40px;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    h1 {
      color: #333;
    }

    .container {
      display: flex;
      justify-content: space-around;
      margin: 20px;
      column-gap: 50px;
      min-height: 40vh;
    }

    section {
      flex: 1;
      padding: 20px;
    }

    .contact-info,
    .contact-form {
      padding: 30px;
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      row-gap: 20px;
    }

    .contact-form form input,
    .contact-form form textarea,
    .contact-form form button {
      display: block !important;
      width: 100% !important;
      margin-bottom: 10px !important;
      padding: 15px !important;
      font-size: 16px !important;
      border: 2px solid #ccc !important;
      border-radius: 8px !important;
      box-sizing: border-box;
    }

    .contact-form form textarea {
      width: 100%;
      resize: vertical;
      min-height: 150px;
    }

    .button6 {
      background-color: #2b3454;
      color: #fff;
      cursor: pointer;
      font-size: 18px;
      padding: 15px;
      border: none;
      border-radius: 8px;
      transition: background-color 0.3s ease;
    }

    .button6:hover {
      background-color: #1c2331;
    }

    .success-message {
      padding: 15px;
      background-color: #4CAF50;
      color: white;
      border-radius: 5px;
      text-align: center;
      font-size: 18px;
    }

    footer {
      background-color: #2b3454;
      color: #fff;
      text-align: center;
      padding: 20px 0;
    }
  </style>
</head>

<body>
  <!-- Success Message Display -->
  <?php if (isset($successMessage)) { ?>
    <div class="success-message" id="successMessage">
      <?php echo $successMessage; ?>
    </div>
  <?php } ?>

  <header>
    <h1>Contact Us</h1>
  </header>
  <div class="container">
    <section class="contact-info">
      <h2>Our Location</h2>
      <p>Gongabu</p>
      <p>Kathmandu, 44700</p>
      <p>Nepal</p>
    </section>
    <section>
      <h2>Send us a Message</h2>
      <form action="#" method="POST" class="contact-form">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Message" required></textarea>
        <button type="submit" class="button6">Send</button>
      </form>
    </section>
  </div>

  <script>
    // Check if the success message is displayed
    <?php if (isset($successMessage)) { ?>
      setTimeout(function () {
        // Hide the success message after 2 seconds
        var successMessage = document.getElementById("successMessage");
        successMessage.style.display = 'none';
      }, 2000); // 2000 milliseconds = 2 seconds
    <?php } ?>
  </script>

  <?php include 'footer.php'; ?>
</body>

</html>