<?php
// login.php

ob_start();
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "campusconnect_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get login form data
$name = $_POST['name'];
$password = $_POST['password'];

// Check if user exists
$sql = "SELECT * FROM users WHERE name = '$name'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // User found
  $row = $result->fetch_assoc();
  
  // Verify password
  if (password_verify($password, $row['password'])) {
    // Correct password
    $_SESSION['name'] = $row['name']; // Save user name in session
    $_SESSION['user_id'] = $row['id']; // Assuming 'id' is the unique user identifier

    header('Location: dashboard.php'); // Redirect to dashboard
    exit(); // Always exit after header redirection
  } else {
    // Wrong password
    echo "<script>alert('Incorrect password!'); window.location.href='index.php';</script>";
  }
} else {
  // No user found
  echo "<script>alert('User not found! Please sign up.'); window.location.href='index.php';</script>";
}

$conn->close();
ob_end_flush();
?>
