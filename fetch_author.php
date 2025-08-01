<?php
// fetch_author.php

include 'db_connection.php'; // your DB connection file

// Check if post_id is passed
if (isset($_GET['post_id']) && !empty($_GET['post_id'])) {
    $post_id = intval($_GET['post_id']); // secure integer conversion

    // Step 1: Get the user_id from posts table
    $postQuery = "SELECT user_id FROM posts WHERE id = $post_id";
    $postResult = mysqli_query($conn, $postQuery);

    if ($postResult && mysqli_num_rows($postResult) > 0) {
        $postRow = mysqli_fetch_assoc($postResult);
        $user_id = $postRow['user_id'];

        if (!empty($user_id)) {
            // Step 2: Now, get the user's details
            $userQuery = "SELECT name, type, position FROM users WHERE id = $user_id";
            $userResult = mysqli_query($conn, $userQuery);

            if ($userResult && mysqli_num_rows($userResult) > 0) {
                $userRow = mysqli_fetch_assoc($userResult);

                if ($userRow['type'] == 'student') {
                    echo "Posted by: " . htmlspecialchars($userRow['name']) . " (Student ID: " . htmlspecialchars($user_id) . ")";
                } elseif ($userRow['type'] == 'teacher') {
                    echo "Posted by: " . htmlspecialchars($userRow['name']) . " (Position: " . htmlspecialchars($userRow['position']) . ")";
                } else {
                    echo "Posted by: " . htmlspecialchars($userRow['name']);
                }
            } else {
                echo "Author details not found.";
            }
        } else {
            echo "No author linked to this post.";
        }
    } else {
        echo "Post not found.";
    }
} else {
    echo "Invalid request.";
}
?>
