<!DOCTYPE html> 

<html>
<head>
    <title>moo</title>
    <link rel="stylesheet" href="../css/whateverstyle.css">
    <link rel="stylesheet" href="../css/layout.css">

 
</head>

<body>
    <header class="site-header">
    <div class="brand">ResTrak • Job Board</div>
    <!------------------------ Navigation Bar to access features ------------->
    <nav class="nav-links">
      <a href="../php/shell.php" class="nav-link">Home</a>
      <a href="../html/resume.html" class="nav-link">Resume Builder</a>
      <a href="../php/jobboard.php" class="nav-link nav-link--active">Job Board</a>
      <a href="../html/tracker.html" class="nav-link">Application Tracker</a>

    </nav>
  </header>

    <script src="../javaScript/jobboard.js"></script>
    <h1 id="page-title">Available Jobs</h1>

   <section id="search-section">

        <div id="search-bar-container">

            <input
                type="text"
                id="keyword-search"
                placeholder="Search jobs, companies...">

        </div>

        <div id="advanced-filters">

            <select id="job-type-filter">
                <option value="">Job Type</option>
                <option value="full-time">Full Time</option>
                <option value="part-time">Part Time</option>
                <option value="contract">Contract</option>
                <option value="internship">Internship</option>
            </select>

            <select id="location-filter">
                <option value="">Location</option>
                <option value="remote">Remote</option>
                <option value="toronto">Toronto</option>
                <option value="vancouver">Vancouver</option>
                <option value="montreal">Montreal</option>
            </select>

            <select id="experience-filter">
                <option value="">Experience</option>
                <option value="entry">Entry Level</option>
                <option value="mid">Mid Level</option>
                <option value="senior">Senior</option>
            </select>

            <input
                type="number"
                id="minimum-salary"
                placeholder="Minimum Salary">

            <button
                id="search-btn"
                type="button"
                onclick="filterJobs()">
                Search
            </button>

            <button
                id="clear-filters-btn"
                type="button"
                onclick="clearFilters()">
                Clear Filters
            </button>

        </div>

    </section>

    <div id="job-container">

        <?php include "jobs.php"; ?>

    </div>

    <h2 id="post-job-heading">
        Don't see your job?
        <a href="#" onclick="openpostform()">
            Post it Here
        </a>
    </h2>

</body>

</html>