<?php
// Database connection setup
$host = 'localhost';
$username = 'root';
$password = ''; // যদি পাসওয়ার্ড থাকে, এখানে দাও
$dbname = 'my restaurant';

// Connect to database
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$food_id = $_POST['food_id'];
$name = $_POST['name'];
$phone = $_POST['phone'];
$address = $_POST['address'];

// SQL query to insert order
$sql = "INSERT INTO orders (food_id, name, phone, address, order_time)
        VALUES (?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $food_id, $name, $phone, $address);

if ($stmt->execute()) {
  echo "<script>alert('Order placed successfully!'); window.location.href='index.html';</script>";
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>




