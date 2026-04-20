<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "root123", "hotel_management");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get form data
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$location = $_POST['location'] ?? '';
$message = $_POST['message'] ?? '';

// Simple validation
$errors = array();

if (empty($full_name)) $errors[] = "Full name is required";
if (empty($email)) $errors[] = "Email is required";
if (empty($phone)) $errors[] = "Phone number is required";
if (empty($location)) $errors[] = "Location is required";
if (empty($message)) $errors[] = "Message is required";

// Show errors if any
if (!empty($errors)) {
    echo "<h2>Errors:</h2><ul>";
    foreach($errors as $error) {
        echo "<li>$error</li>";
    }
    echo "</ul><a href='contact.html'>Go Back</a>";
    mysqli_close($conn);
    exit();
}

// Escape special characters
$full_name = mysqli_real_escape_string($conn, $full_name);
$email = mysqli_real_escape_string($conn, $email);
$phone = mysqli_real_escape_string($conn, $phone);
$location = mysqli_real_escape_string($conn, $location);
$message = mysqli_real_escape_string($conn, $message);

// Insert into database
$sql = "INSERT INTO contacts (full_name, email, phone, location, message) 
        VALUES ('$full_name', '$email', '$phone', '$location', '$message')";

if (mysqli_query($conn, $sql)) {
    // Success
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Message Sent</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <div class='header'>
            <h1>Grand Hotel</h1>
        </div>
        <div class='navbar'>
            <a href='index.html'>Home</a>
            <a href='contact.html'>Contact Us</a>
        </div>
        <div class='container'>
            <h2>✓ Message Sent Successfully!</h2>
            <p>Thank you $full_name for contacting us.</p>
            <p>We will respond within 24 hours.</p>
            <a href='contact.html' class='btn'>Send Another Message</a>
            <a href='index.html' class='btn'>Back to Home</a>
        </div>
        <div class='footer'>
            <p>&copy; 2024 Grand Hotel - Huye, Rwanda</p>
        </div>
    </body>
    </html>";
} else {
    // Error
    echo "<h2>Error:</h2>";
    echo "<p>Could not save your message. Please try again.</p>";
    echo "<p>Error: " . mysqli_error($conn) . "</p>";
    echo "<a href='contact.html'>Go Back</a>";
}

mysqli_close($conn);
?>