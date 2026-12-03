<?php
if(session_status()=== PHP_SESSION_NONE){
    session_start();
}

$isLoggedIn = !empty($_SESSION["user_id"]);
$username = htmlspecialchars($_SESSION["username"] ?? "Account");

$trackerFile = __DIR__ . "/applications.json"; // update if your tracker uses a different file or DB
$applications = array();

if (is_readable($trackerFile)) {
    $decoded = json_decode(file_get_contents($trackerFile), true);
    if (is_array($decoded)) {
        $applications = $decoded;
    }
}

$totalApps = count($applications);
$statusCounts = array(
    "Applied" => 0,
    "Interview" => 0,
    "Offer" => 0,
    "Rejected" => 0,
);

foreach ($applications as $app) {
    $status = $app["status"] ?? "Applied";
    if (!isset($statusCounts[$status])) {
        $statusCounts[$status] = 0;
    }
    $statusCounts[$status]++;
}

$recentApps = array_slice(array_reverse($applications), 0, 5);
?>
<!------------------------------- Shell.html starts here --------------------->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home</title>
  <!---------------------------- Linking CSS Sheets --------------------->
  <link rel="stylesheet" href="../css/variables.css">
  <link rel="stylesheet" href="../css/layout.css">
</head>
<body>
  <!-- The logo sit here; The Navigation bar-->
  <header class="site-header">
    <div class="brand">ResTrak</div>
    <!------------------------ Navigation Bar to access features ------------->
    <nav class="nav-links">
      <a href="../php/shell.php" class="nav-link nav-link--active">Home</a>
      <a href="../html/resume.html" class="nav-link">Resume Builder</a>
      <a href="../php/jobboard.php" class="nav-link">Job Board</a>
      <a href="../html/tracker.html" class="nav-link">Application Tracker</a>

      <?php if ($isLoggedIn): ?>
        <span class="nav-link">Hi, <?= $username ?></span>
        <a href="logout.php" class="nav-link">Log Out</a>
      <?php else: ?>
        <a href="../html/login.html" class="login-btn">Log In</a>
      <?php endif; ?>

    </nav>
  </header>

  <!-------------------------------- Main Body ---------------------------------->
  <div class="dashboard">
    <main class="dashboard-main">
      <!-- Welcome Hero -->
      <section class="welcome">
        <h1>Welcome to the ResTrak.</h1>
        <p>Your all-in-one hub to build your resume, find opportunities, and track applications.</p>
      </section>

      <!-- Main Feature Cards -->
      <div class="cards-grid">
        <!-------------------------------------------------------====== Resume Card ---------------------------->
        <article class="feature-card feature-card--job">
          <h2>Resume</h2>
          <img src="../assets/resIcon.png" alt="Search Resume" class="job-board-icon">
          <a href="../html/resume.html" class="primary-btn">Go</a>
        </article>

    <!--------------------------------------------------------------- Job Board Card ---------------------------------------------------------->
        <article class="feature-card feature-card--job">
          <h2>Job Board</h2>
          <img src="../assets/JobBoardIcon.png" alt="Search Jobs" class="job-board-icon">
          <a href="../php/jobboard.php" class="primary-btn">Go</a>
        </article>

      <!-------------------------------------------------------------- Tracker Card ---------------------------------------------------------->    
        <article class="feature-card feature-card--job">
          <h2>Tracker</h2>
          <img src="../assets/tracker.png" alt="Search Jobs" class="job-board-icon">
          <a href="../html/tracker.html" class="primary-btn">Go</a>
          
        </article>

      </div>
    </main>
  <script src="../javaScript/shell.js"></script>
</body>
</html>