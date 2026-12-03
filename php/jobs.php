<?php

$search = $_GET['search'] ?? '';
$jobType = $_GET['jobType'] ?? '';
$location = $_GET['location'] ?? '';

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "joblistings"
);

$result = $conn->query(
    "SELECT * FROM joblistings
     WHERE Status='Approved'"
);

echo "<div id='job-container'>";

while($job = $result->fetch_assoc()) {

    echo "
    <div
        class='job-card'
        data-title='" . strtolower($job['JobTitle']) . "'
        data-company='" . strtolower($job['Company']) . "'
        data-location='" . strtolower($job['Location']) . "'
        data-jobtype='" . strtolower($job['JobType']) . "'
        data-salary='" . $job['Salary'] . "'>

        <h2>{$job['JobTitle']}</h2>

        <p>
            <strong>Company:</strong>
            {$job['Company']}
        </p>

        <p>
            <strong>Location:</strong>
            {$job['Location']}
        </p>

        <p>
            <strong>Salary:</strong>
            {$job['Salary']}
        </p>

        <p>
            <strong>JobType:</strong>
            {$job['JobType']}
        </p>

        <button
            class='apply-btn'
            onclick='trackJob({$job['ID']})'>
            Apply
        </button>

    </div>
    ";
}
?>