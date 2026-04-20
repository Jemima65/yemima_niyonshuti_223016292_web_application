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
$menu_item = $_POST['menu_item'] ?? '';
$address = $_POST['address'] ?? '';
$order_date = $_POST['order_date'] ?? '';

// Insert into database
$sql = "INSERT INTO orders (full_name, email, phone, menu_item, address, order_date) 
        VALUES ('$full_name', '$email', '$phone', '$menu_item', '$address', '$order_date')";

if (mysqli_query($conn, $sql)) {
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Order Confirmation</title>
        <link rel='stylesheet' href='style.css'>
    </head>
    <body>
        <div class='header'>
            <h1>Grand Hotel</h1>
        </div>
        <div class='navbar'>
            <a href='index.html'>Home</a>
            <a href='menu.html'>Menu</a>
            <a href='order.html'>Order</a>
            <a href='contact.html'>Contact Us</a>
        </div>
        <div class='container'>
            <h2>Order Placed Successfully!</h2>
            <p>Thank you for your order, $full_name!</p>
            <p>We will deliver your order to: $address</p>
            <p>Order Date: $order_date</p>
            <a href='order.html' class='btn'>Place Another Order</a>
            <a href='index.html' class='btn'>Back to Home</a>
        </div>
        <div class='footer'>
            <p>&copy; 2024 Grand Hotel. All rights reserved.</p>
        </div>
    </body>
    </html>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>