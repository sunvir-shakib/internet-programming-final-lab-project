<?php
// signup.php

// Database connection
$servername = "localhost"; // or "127.0.0.1"
$username = "root"; // default username
$password = ""; // default password
$dbname = "campusconnect_db"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hashing password
$type = $_POST['type'];

$student_id = isset($_POST['student_id']) ? $_POST['student_id'] : null;
$position = isset($_POST['position']) ? $_POST['position'] : null;

// Insert user into database
$sql = "INSERT INTO users (name, password, type, student_id, position) VALUES ('$name', '$password', '$type', '$student_id', '$position')";

if ($conn->query($sql) === TRUE) {
  echo "<script>alert('Signup successful! You can now login.'); window.location.href='index.php';</script>";
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
