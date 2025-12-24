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
    $entered_otp = $_POST['otp'];
    $email = $_SESSION['email'];

    // Fetch user
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);
    $user = $result->fetch_assoc();

    if ($user['otp'] == $entered_otp) {
        echo "<h2>✅ Login Successful!</h2>";
    } else {
        echo "<h2>❌ Incorrect OTP. Please try again.</h2>";
    }
}
?>
