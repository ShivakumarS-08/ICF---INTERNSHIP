<?php
session_start();

// database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login_system";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $entered_password = $_POST['password'];

    // Fetch user
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Check password
        if (password_verify($entered_password, $user['password'])) {
            // Generate OTP
            $otp = rand(1000, 9999);

            // Update OTP in DB
            $update_sql = "UPDATE users SET otp='$otp' WHERE email='$email'";
            $conn->query($update_sql);

            // Send OTP via Telegram
            $token = "7273837125:AAFnm2QAkLcSkVJ2BHGqoJLb12oyn7ZyAqY";
            $chat_id = "7655860864";

            $message = "🔐 Your Login OTP is: $otp";

            file_get_contents("https://api.telegram.org/bot$token/sendMessage?chat_id=$chat_id&text=".urlencode($message));

            // Save email to session for verifying later
            $_SESSION['email'] = $email;

            // Show OTP input form
            echo "<h3>OTP sent to your Telegram. Enter it below:</h3>
                  <form method='POST' action='verify_otp.php'>
                    <input type='text' name='otp' placeholder='Enter OTP' required><br><br>
                    <input type='submit' value='Verify OTP'>
                  </form>";

        } else {
            echo "<p>Incorrect Password.</p>";
        }
    } else {
        echo "<p>No user found with this email.</p>";
    }
}
?>

<!-- Login Form -->
<h1>Login</h1>
<form method="POST">
  <label>Email:</label><br>
  <input type="email" name="email" required><br><br>

  <label>Password:</label><br>
  <input type="password" name="password" required><br><br>

  <input type="submit" value="Login">
</form>





