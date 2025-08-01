<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "campusconnect_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch posts and author details
$sql = "SELECT posts.*, users.name, users.type, users.student_id, users.position 
        FROM posts 
        LEFT JOIN users ON posts.user_id = users.id 
        ORDER BY posts.id DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Board - CampusConnect</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f7;
        }
        .card {
            background: #ffffff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            flex-direction: column;
        }
        .card:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .card-title {
            color: #2c3e50;
            font-weight: bold;
        }
        .card-text {
            color: #212121;
            font-size: 14px;
        }
        /* Modal design */
        .modal-content {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
        }
        .modal-header {
            border-bottom: none;
        }
        .modal-title {
            color: #2c3e50;
            font-weight: bold;
        }
        .modal-body {
            background-color: #ecf0f1;
            padding: 20px;
            border-radius: 8px;
            color: #212121;
        }
        .card .card-category, 
        .card .card-title, 
        .card .card-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg" style="background-color: #34495e;">
    <div class="container">
        <a class="navbar-brand text-white fs-5" href="index.php">CampusConnect</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link text-white" href="index.html#updates">Updates</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="index.html#discover">Discover</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="index.html#howToStart">Get Started</a></li>
                <li class="nav-item"><a class="nav-link text-white" href="community.php">Community Board</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Posts -->
<div class="container my-5">
    <div class="row g-4">
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <div class="col-md-3">
        <div class="card" 
            data-bs-toggle="modal" 
            data-bs-target="#postModal" 
            data-category="<?php echo htmlspecialchars($row['category']); ?>" 
            data-title="<?php echo htmlspecialchars($row['title']); ?>" 
            data-description="<?php echo htmlspecialchars($row['description']); ?>"
            data-published-date="<?php echo date("F j, Y", strtotime($row['published_date'])); ?>"
            data-author-name="<?php echo htmlspecialchars($row['name']); ?>"
            data-author-details="<?php echo htmlspecialchars($row['type'] == 'student' ? $row['student_id'] : $row['position']); ?>"> <!-- Pass author details -->
            
            <div class="card-date" style="font-size:12px; color:gray;">
                <?php echo date("F j, Y", strtotime($row['published_date'])); ?>
            </div>
            <div class="card-category">
                <?php echo htmlspecialchars($row['category']); ?>
            </div>
            <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
            <p class="card-text">
                <?php
                    $desc_words = explode(' ', $row['description']);
                    $short_desc = implode(' ', array_slice($desc_words, 0, 25));
                    echo htmlspecialchars($short_desc) . (count($desc_words) > 25 ? '...' : '');
                ?>
            </p>
        </div>
    </div>
    <?php } ?>
    </div>
</div>

<!-- Modal Popup -->
<div class="modal fade" id="postModal" tabindex="-1" aria-labelledby="postModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="modalCategory"></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Display Published Date just below the Category -->
        <div id="modalPublishedDate" style="font-size: 12px; color: #7f8c8d; margin-top: 5px;"></div>
        <h5 id="modalTitle"></h5>
        <div class="mt-3" id="modalDescription" style="background: #ecf0f1; padding: 15px; border-radius: 5px;"></div>
        <div id="modalAuthorDetails" style="font-size: 14px; margin-top: 15px; color: #34495e;"></div> <!-- Author details section -->
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap JS and custom script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var postModal = document.getElementById('postModal');
    postModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var category = button.getAttribute('data-category');
        var title = button.getAttribute('data-title');
        var description = button.getAttribute('data-description');
        var publishedDate = button.getAttribute('data-published-date');
        var authorName = button.getAttribute('data-author-name');
        var authorDetails = button.getAttribute('data-author-details');

        var modalCategory = postModal.querySelector('#modalCategory');
        var modalTitle = postModal.querySelector('#modalTitle');
        var modalDescription = postModal.querySelector('#modalDescription');
        var modalPublishedDate = postModal.querySelector('#modalPublishedDate');
        var modalAuthorDetails = postModal.querySelector('#modalAuthorDetails');

        modalCategory.textContent = category;
        modalTitle.textContent = "Title: " + title;
        modalDescription.textContent = description;
        modalPublishedDate.textContent = "Published Date: " + publishedDate;
        modalAuthorDetails.textContent = "Author: " + authorName + " (" + authorDetails + ")";
    });
</script>

</body>
</html>
