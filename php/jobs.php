<div id="job-container">

<?php

$file = "jobs.json";

$jobs = [];

if (file_exists($file)) {
    $jobs = json_decode(file_get_contents($file), true);
}

$titleFilter = $_GET['title'] ?? '';
$companyFilter = $_GET['company'] ?? '';
$locationFilter = $_GET['location'] ?? '';
$salaryFilter = $_GET['salary'] ?? '';

$foundJobs = false;

foreach ($jobs as $job) {

    if (
        $titleFilter != '' &&
        stripos($job["title"], $titleFilter) === false
    ) {
        continue;
    }

    if (
        $companyFilter != '' &&
        stripos($job["company"], $companyFilter) === false
    ) {
        continue;
    }

    if (
        $locationFilter != '' &&
        stripos($job["location"], $locationFilter) === false
    ) {
        continue;
    }

    $foundJobs = true;

    echo '
    <div class="job-card">
        <h2>' . $job["title"] . '</h2>

        <p>
            <strong>Company:</strong>
            ' . $job["company"] . '
        </p>

        <p>
            <strong>Location:</strong>
            ' . $job["location"] . '
        </p>

        <button class="apply-btn">Apply</button>
    </div>';
}

if (!$foundJobs) {
    echo '
    <div class="no-results">
        <h2>No jobs found</h2>
        <p>Try changing or clearing your filters.</p>
    </div>';
}

    echo '
    <div class="job-card">
        <h2>' . $job["title"] . '</h2>

        <p>
            <strong>Company:</strong>
            ' . $job["company"] . '
        </p>

        <p>
            <strong>Location:</strong>
            ' . $job["location"] . '
        </p>

        <p>
            <strong>Salary:</strong>
            ' . $job["salary"] . '
        </p>

        <button class="apply-btn" onclick="addtotracker()">
            Apply
        </button>
    </div>';

?>

</div>