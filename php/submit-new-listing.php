<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "joblistings"
);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$title = $_POST['title'];
$company = $_POST['company'];
$location = $_POST['location'];
$salary = $_POST['salary'];
$link = $_POST['reflink'];
$description = $_POST['description'];
$JobType = $_POST['JobType'];

$sql = "INSERT INTO joblistings
(JobTitle, Company, Location, Salary, Reference_link,
Description, JobType, Status)
VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssss",
    $title,
    $company,
    $location,
    $salary,
    $link,
    $description,
    $JobType
);

$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Job added successfully!";
} else {
    echo "Failed to add job.";
}

$stmt->close();
$conn->close();

header("Location: jobboard.php");
exit();

?>