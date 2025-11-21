<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hotel Reservation System - Log in</title>
  <link rel="stylesheet" href="./css/log.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
  <style>
    /* Inline Styles */
    .password-container {
      position: relative;
      margin-top: 10px;
    }

    .password {
      padding-right: 40px;
    }

    .togglePassword {
      position: absolute;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      cursor: pointer;
    }

    .error-message {
      color: red;
      font-size: clamp(0.75rem, 0.7067rem + 0.1923vw, 0.875rem);
      margin-top: 5px;
    }

    .sign a {
      color: white;
      text-decoration: none;
      display: block;
      width: 100%;
    }

    .sign button {
      width: 100%;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .form {
        padding: 10px;
      }

      .button,
      .button-1 {
        width: 100%;
        font-size: 1rem;
      }
    }
  </style>
</head>

<body>
  <div class="form">
    <form action="loginverification.php" method="post" onsubmit="return validateForm()">

      <h2 class="h2">EasyBookings</h2>
      <div class="login">
        <!-- Email Field -->
        <input type="email" id="email" name="email" placeholder="Enter your email" required />

        <!-- Password Field with Toggle -->
        <div class="password-container">
          <input type="password" class="password" placeholder="Enter your password" name="password" id="password"
            required minlength="6">
          <i class="fas fa-eye-slash togglePassword" aria-label="Toggle password visibility"></i>

          <!-- Error Message -->
          <?php if (isset($error_message)): ?>
            <div class="error-message">
              <?php echo htmlspecialchars($error_message); ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="button">Log In</button>
      </div>
      <p>or</p>

      <!-- Create Account -->
      <div class="sign">
        <button class="button-1">
          <a href="signup.php">Create an account?</a>
        </button>
      </div>
    </form>
  </div>

  <!-- JavaScript -->
  <script>
    // Password toggle visibility
    const togglePassword = document.querySelector('.togglePassword');
    const passwordField = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
      const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordField.setAttribute('type', type);

      // Toggle between 'eye' and 'eye-slash' icons
      this.classList.toggle('fa-eye');
      this.classList.toggle('fa-eye-slash');
    });

    // Form validation function
    function validateForm() {
      const email = document.getElementById('email').value;
      const password = document.getElementById('password').value;

      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (!emailRegex.test(email)) {
        alert("Please enter a valid email address.");
        return false;
      }

      if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
      }

      return true;
    }
  </script>
</body>

</html>