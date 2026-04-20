<?php
session_start();

$conn = mysqli_connect("localhost", "root", "root123", "hotel_management");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';  // DON'T use md5() here

// Query with plain text password
$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['username'] = $username;
    header("Location: admin-dashboard.php");
    exit();
} else {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Login Failed</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <div class='container'>
            <h2>Login Failed!</h2>
            <p>Invalid username or password.</p>
            <p><strong>Use these credentials:</strong><br>
            Username: admin<br>
            Password: admin1</p>
            <a href='login.html' class='btn'>Try Again</a>
        </div>
    </body>
    </html>";
}

mysqli_close($conn);
?>