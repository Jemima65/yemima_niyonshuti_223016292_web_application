<?php

// 1. Database connection
$conn = mysqli_connect("localhost", "root", "root123", "student_registration");

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Get form data with null coalescing (prevents undefined array key warnings)
$first_name = $_POST['first_name'] ?? '';
$last_name = $_POST['last_name'] ?? '';

$day = $_POST['day'] ?? '';
$month = $_POST['month'] ?? '';
$year = $_POST['year'] ?? '';

$email = $_POST['email'] ?? '';
$mobile = $_POST['mobile'] ?? '';

$gender = $_POST['gender'] ?? '';
$address = $_POST['address'] ?? '';
$city = $_POST['city'] ?? '';
$pincode = $_POST['pincode'] ?? '';
$state = $_POST['state'] ?? '';
$country = $_POST['country'] ?? '';

$other_hobby = $_POST['other_hobby'] ?? '';

// Handle multiple hobbies
$hobbies = "";
if (isset($_POST['hobbies'])) {
    $hobbies = implode(",", $_POST['hobbies']);
}

// Qualifications
$classx_board = $_POST['classx_board'] ?? '';
$classx_percent = $_POST['classx_percent'] ?? '';
$classx_year = $_POST['classx_year'] ?? '';

$class12_board = $_POST['class12_board'] ?? '';
$class12_percent = $_POST['class12_percent'] ?? '';
$class12_year = $_POST['class12_year'] ?? '';

$grad_board = $_POST['grad_board'] ?? '';
$grad_percent = $_POST['grad_percent'] ?? '';
$grad_year = $_POST['grad_year'] ?? '';

$masters_board = $_POST['masters_board'] ?? '';
$masters_percent = $_POST['masters_percent'] ?? '';
$masters_year = $_POST['masters_year'] ?? '';

$course = $_POST['course'] ?? '';

// 3. Insert Query
$sql = "INSERT INTO student_form (
    first_name, last_name,
    birth_day, birth_month, birth_year,
    email, mobile,
    gender, address, city, pin_code, state, country,
    hobbies, other_hobby,
    classx_board, classx_percentage, classx_year,
    class12_board, class12_percentage, class12_year,
    graduation_board, graduation_percentage, graduation_year,
    masters_board, masters_percentage, masters_year,
    course_applied
) VALUES (
    '$first_name', '$last_name',
    '$day', '$month', '$year',
    '$email', '$mobile',
    '$gender', '$address', '$city', '$pincode', '$state', '$country',
    '$hobbies', '$other_hobby',
    '$classx_board', '$classx_percent', '$classx_year',
    '$class12_board', '$class12_percent', '$class12_year',
    '$grad_board', '$grad_percent', '$grad_year',
    '$masters_board', '$masters_percent', '$masters_year',
    '$course'
)";

// 4. Execute
if (mysqli_query($conn, $sql)) {
    echo "Data inserted successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

// 5. Close connection
mysqli_close($conn);

?>