<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get data from form
$first_name = $_POST['first_name'] ?? '';
$last_name = $_POST['last_name'] ?? '';
$city_name = $_POST['city_name'] ?? '';
$email = $_POST['email'] ?? '';

// Connect to MySQL
$con = mysqli_connect("localhost", "root", "", "registration");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Prepare insert query
$sql = "INSERT INTO student (first_name, last_name, city_name, email) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($con));
}

// Bind and execute
mysqli_stmt_bind_param($stmt, "ssss", $first_name, $last_name, $city_name, $email);

if (mysqli_stmt_execute($stmt)) {
    echo "✅ Values added Successfully!<br><br>";
    echo "First Name: " . htmlspecialchars($first_name) . "<br>";
    echo "Last Name: " . htmlspecialchars($last_name) . "<br>";
    echo "City: " . htmlspecialchars($city_name) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
} else {
    echo "❌ Execute failed: " . mysqli_stmt_error($stmt);
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>