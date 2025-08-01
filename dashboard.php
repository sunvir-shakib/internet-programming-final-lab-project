<?php
// dashboard.php

session_start();

// Connect to database
$conn = new mysqli("localhost", "root", "", "campusconnect_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // If no session user_id, redirect to index.php (login page)
    header("Location: index.php");
    exit();
}

// Get user info from session
$name = $_SESSION['name'];
$user_id = $_SESSION['user_id'];

// Fetch user data from the database (for student or teacher details)
$sql = "SELECT * FROM users WHERE id = '$user_id'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    die("User not found.");
}

// Check user role
$role = isset($user['type']) ? $user['type'] : null; // Safely check if role exists

// Initialize extra info
$extraInfo = "";
if ($role == 'student') {
    // For student, display the student_id
    $extraInfo = "Student ID: " . $user['student_id']; // Show student ID
} elseif ($role == 'teacher') {
    // For teacher, display the position
    $extraInfo = "Position: " . $user['position']; // Show teacher position
}

// Initialize success message
$successMessage = "";

// Check if the publish form is submitted
if (isset($_POST['publish'])) {
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);



    // Insert into posts table
    $sql = "INSERT INTO posts (category, title, description, user_id) VALUES ('$category', '$title', '$description', '$user_id')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Post published successfully!'); window.location.href='dashboard.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard - CampusConnect</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #ffffff;
    }
    .sidebar {
      background: #34495e;
      color: white;
      min-height: 100vh;
      padding: 20px;
      width: 300px; /* Increase width by 100px */
    }
    .publish-btn {
      background-color: #f39c12;
      border: none;
      padding: 10px 20px;
      color: white;
    }
    .publish-btn:hover {
      background-color: #e67e22;
    }
    .logout-btn {
      background-color: #e74c3c;
      border: none;
      padding: 5px 15px;
      color: white;
      text-decoration: none;
    }
    .logout-btn:hover {
      background-color: #c0392b;
    }
  </style>
</head>
<body>
  <div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column justify-content-between">
      <div>
        <h5>Welcome,</h5>
        <p class="fs-5"><?php echo htmlspecialchars($name); ?></p>
        <!-- Display extra info for student or teacher -->
        <p class="fs-6"><?php echo $extraInfo; ?></p>
      </div>
      <div>
        <a href="logout.php" class="logout-btn">Logout</a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="container mt-5">
      <h2>Create Post</h2>
      <!-- The Form -->
      <form action="dashboard.php" method="POST">
        <div class="mb-3">
            <label for="category" class="form-label">Select Category</label>
            <select name="category" id="category" class="form-select" required>
                <option value="">-- Select Category --</option>
                <option value="Notice">Notice</option>
                <option value="Event">Event</option>
                <option value="Meeting">Meeting</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" class="form-control" rows="5" required></textarea>
        </div>

        <button type="submit" class="publish-btn" name="publish">Publish</button>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
