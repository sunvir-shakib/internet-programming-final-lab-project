<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampucConnect-Stay Informed, Stay Connected</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- FontAwesome for Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<style>
.post-link {
    text-decoration: none !important;
    color: #2c3e50 !important;
    font-weight: 500 !important;
    transition: color 0.3s !important;
}

.post-link:hover {
    color: #3498db !important;
    text-decoration: underline !important;
}
</style>

</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand text-white fs-5" href="index.php">CampusConnect</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link text-white" href="#updates">Updates</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#discover">Discover</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#howToStart">Get Started</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="community.php">Community Board</a></li>
                </ul>
            </div>
            <div>
            <button class="btn btn-warning text-dark" data-bs-toggle="modal" data-bs-target="#loginModal">Dashboard</button>
            </div>
        </div>
    </nav>
    
    <!-- Banner Section -->
    <section class="banner">
        <div class="banner-content">
            <h1>CampusConnect</h1>
            <p>This project will help university students and teachers to publish notices, create events, organize meetings, and conduct seminars.</p>
        </div>
    </section>

  <!-- Notices & Upcoming Events Section -->
<section class="notices-events container mt-5" id="updates">
    <!-- Connect to Database -->
    <?php
    // Include your database connection
    include 'db_connection.php'; // Ensure this file has the correct DB connection

    // Fetch 3 latest notices
    $noticeQuery = "SELECT id, title, description, category FROM posts WHERE category='notice' ORDER BY created_at DESC LIMIT 3";
    $noticeResult = mysqli_query($conn, $noticeQuery);

    // Fetch 3 latest events
    $eventQuery = "SELECT id, title, description, category FROM posts WHERE category='event' ORDER BY created_at DESC LIMIT 3";
    $eventResult = mysqli_query($conn, $eventQuery);

    // Fetch 3 latest meetings
    $meetingQuery = "SELECT id, title, description, category FROM posts WHERE category='meeting' ORDER BY created_at DESC LIMIT 3";
    $meetingResult = mysqli_query($conn, $meetingQuery);
    ?>

    <!-- Notices Section -->
<div class="notices mx-auto">
    <h2 class="section-title">NOTICE</h2>
    <ul class="list-unstyled">
        <?php while($notice = mysqli_fetch_assoc($noticeResult)): ?>
            <li>
                🛎️ <a href="#" class="post-link sms" data-bs-toggle="modal" data-bs-target="#postModal" 
                    data-title="<?php echo htmlspecialchars($notice['title']); ?>" 
                    data-description="<?php echo htmlspecialchars($notice['description']); ?>"
                    data-category="<?php echo htmlspecialchars($notice['category']); ?>"
                    data-post-id="<?php echo $notice['id']; ?>">
                    <?php echo htmlspecialchars($notice['title']); ?>
                </a>
            </li>
        <?php endwhile; ?>
    </ul>
</div>

<!-- Events & Meetings Section -->
<div class="row mt-4">
    <!-- Events Column -->
    <div class="col-md-6 events">
        <h2 class="section-title">EVENTS</h2>
        <ul class="list-unstyled">
            <?php while($event = mysqli_fetch_assoc($eventResult)): ?>
                <li>
                    🎉 <a href="#" class="post-link sms" data-bs-toggle="modal" data-bs-target="#postModal" 
                        data-title="<?php echo htmlspecialchars($event['title']); ?>" 
                        data-description="<?php echo htmlspecialchars($event['description']); ?>"
                        data-category="<?php echo htmlspecialchars($event['category']); ?>"
                        data-post-id="<?php echo $event['id']; ?>">
                        <?php echo htmlspecialchars($event['title']); ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>

    <!-- Meetings Column -->
    <div class="col-md-6 meetings">
        <h2 class="section-title">MEETINGS</h2>
        <ul class="list-unstyled">
            <?php while($meeting = mysqli_fetch_assoc($meetingResult)): ?>
                <li>
                    📅 <a href="#" class="post-link sms" data-bs-toggle="modal" data-bs-target="#postModal" 
                        data-title="<?php echo htmlspecialchars($meeting['title']); ?>" 
                        data-description="<?php echo htmlspecialchars($meeting['description']); ?>"
                        data-category="<?php echo htmlspecialchars($meeting['category']); ?>"
                        data-post-id="<?php echo $meeting['id']; ?>">
                        <?php echo htmlspecialchars($meeting['title']); ?>
                    </a>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
</div>

</section>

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
        <!-- Author info (name/position) -->
        <div id="modalAuthor" style="margin-top: 15px; font-size: 14px; color: #7f8c8d;"></div>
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
        var title = button.getAttribute('data-title');
        var description = button.getAttribute('data-description');
        var category = button.getAttribute('data-category');
        var postId = button.getAttribute('data-post-id');

        var modalTitle = postModal.querySelector('#modalTitle');
        var modalDescription = postModal.querySelector('#modalDescription');
        var modalCategory = postModal.querySelector('#modalCategory');
        var modalAuthor = postModal.querySelector('#modalAuthor');
        
        modalCategory.textContent = category;
        modalTitle.textContent = title;
        modalDescription.textContent = description;

        // Fetch author details for the post
        fetchAuthorDetails(postId, modalAuthor);
    });

    // Function to fetch author details
    function fetchAuthorDetails(postId, modalAuthor) {
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'fetch_author.php?post_id=' + postId, true);
        xhr.onload = function () {
            if (xhr.status == 200) {
                modalAuthor.innerHTML = xhr.responseText;
            }
        };
        xhr.send();
    }
</script>



<!-- 3rd Section: More Than Just Events -->
<section class="more-than-events text-center container mt-5" id="discover">
    <h2 class="section-heading">
        <span class="highlight">More</span> than just events
    </h2>
    <p class="section-bio">
        From making new friends to exploring new passions, Meetup connects you with people and experiences that make life more meaningful.
    </p>

    <!-- Icon Boxes (2 Rows, 3 Columns Each) -->
    <div class="row mt-4">
        <!-- First Row -->
        <div class="col-md-4">
            <div class="icon-box">
                <i class="fas fa-users"></i>
                <h3>Community</h3>
                <p>Connect with people who share your interests.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="icon-box">
                <i class="fas fa-lightbulb"></i>
                <h3>Innovation</h3>
                <p>Discover new ideas and creative solutions.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="icon-box">
                <i class="fas fa-handshake"></i>
                <h3>Networking</h3>
                <p>Meet professionals to grow your career.</p>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Second Row -->
        <div class="col-md-4">
            <div class="icon-box">
                <i class="fas fa-calendar-alt"></i>
                <h3>Workshops</h3>
                <p>Attend sessions to learn new skills.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="icon-box">
                <i class="fas fa-heart"></i>
                <h3>Passions</h3>
                <p>Find activities that you truly enjoy.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="icon-box">
                <i class="fas fa-globe"></i>
                <h3>Opportunities</h3>
                <p>Explore new chances for growth and fun.</p>
            </div>
        </div>
    </div>
</section>

<!-- 4th Section: Getting Started -->
<section class="getting-started text-center container mt-5" id="howToStart">
    <h2 class="section-heading">
        Getting started is <span class="highlight">easy</span>
    </h2>
    <p class="section-bio">
        Join Meetup in just a few steps and start discovering events, meeting new people, and exploring your interests!
    </p>

    <!-- Steps Row -->
    <div class="row mt-4">
        <!-- Step 1 -->
        <div class="col-md-4">
            <div class="step-box">
                <h3 class="step-number">1</h3>
                <h4>Join for free</h4>
                <p>Create your account in seconds—it's fast and free.</p>
            </div>
        </div>

        <!-- Step 2 -->
        <div class="col-md-4">
            <div class="step-box">
                <h3 class="step-number">2</h3>
                <h4>Discover what excites you</h4>
                <p>Explore events, connect with communities, and dive into your interests.</p>
            </div>
        </div>

        <!-- Step 3 -->
        <div class="col-md-4">
            <div class="step-box">
                <h3 class="step-number">3</h3>
                <h4>Jump in and have fun</h4>
                <p>Meet great people, try something new, and make real connections.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer Section -->
<footer class="footer mt-5">
    <div class="container">
        <!-- First Row -->
        <div class="row">
            <!-- Your Account Column -->
            <div class="col-md-6">
                <h5 class="footer-title">Your Account</h5>
                <ul class="footer-links">
                    <li><a href="#">Sign Up</a></li>
                    <li><a href="#">Log In</a></li>
                    <li><a href="#">Help</a></li>
                </ul>
            </div>

            <!-- CampusConnect Column -->
            <div class="col-md-6">
                <h5 class="footer-title">CampusConnect</h5>
                <ul class="footer-links">
                    <li><a href="#">Page 1</a></li>
                    <li><a href="#">Page 2</a></li>
                    <li><a href="#">Page 3</a></li>
                </ul>
            </div>
        </div>

        <!-- Second Row: Social Media -->
        <div class="row mt-4">
            <div class="col text-center">
                <h5 class="footer-title">Follow Us</h5>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>

        <!-- Third Row: Copyright -->
        <div class="row mt-4">
            <div class="col text-center">
                <p class="copyright">© 2025 CampusConnect. All Rights Reserved.</p>
            </div>
        </div>
    </div>
</footer>




    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

 
<!-- Modal for Login and Sign Up -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="loginModalLabel">Welcome</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <div class="modal-body">
        <!-- Tabs -->
        <ul class="nav nav-tabs" id="loginTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">
              Login
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="signup-tab" data-bs-toggle="tab" data-bs-target="#signup" type="button" role="tab">
              Sign Up
            </button>
          </li>
        </ul>

        <div class="tab-content mt-3" id="loginTabContent">
          
          <!-- Login Form -->
          <div class="tab-pane fade show active" id="login" role="tabpanel">
            <form action="login.php" method="POST">
              <div class="mb-3">
                <label for="loginName" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" id="loginName" required>
              </div>
              <div class="mb-3">
                <label for="loginPassword" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="loginPassword" required>
              </div>
              <button type="submit" class="btn btn-warning w-100">Login</button>
            </form>
          </div>

          <!-- Sign Up Form -->
          <div class="tab-pane fade" id="signup" role="tabpanel">
            <form action="signup.php" method="POST">
              <div class="mb-3">
                <label for="signupName" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" id="signupName" required>
              </div>
              <div class="mb-3">
                <label for="signupPassword" class="form-label">Password</label>
                <input type="password" name="password" class="form-control" id="signupPassword" required>
              </div>
              <div class="mb-3">
                <label for="signupType" class="form-label">Type</label>
                <select class="form-select" name="type" id="signupType" required onchange="toggleExtraField()">
                  <option value="">Select Type</option>
                  <option value="student">Student</option>
                  <option value="teacher">Teacher</option>
                </select>
              </div>
              <div class="mb-3" id="studentField" style="display:none;">
                <label for="student_id" class="form-label">Student ID</label>
                <input type="text" name="student_id" class="form-control" id="student_id">
              </div>
              <div class="mb-3" id="teacherField" style="display:none;">
                <label for="position" class="form-label">Position</label>
                <input type="text" name="position" class="form-control" id="position">
              </div>
              <button type="submit" class="btn btn-success w-100">Sign Up</button>
            </form>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- Script to toggle extra field -->
<script>
function toggleExtraField() {
  const type = document.getElementById('signupType').value;
  document.getElementById('studentField').style.display = (type === 'student') ? 'block' : 'none';
  document.getElementById('teacherField').style.display = (type === 'teacher') ? 'block' : 'none';
}
</script>

  
  
</body>
</html>
