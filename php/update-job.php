<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "joblistings"
);

$id = $_POST['id'];
$title = $_POST['title'];
$company = $_POST['company'];
$salary = $_POST['salary'];
$reflink = $_POST['reflink'];
$description = $_POST['description'];
$JobType = ['JobType'];
$Status = ['Status'];

$stmt = $conn->prepare("
UPDATE joblistings
SET
    JobTitle=?,
    Company=?,
    Location=?,
    Salary=?,
    Reference_link=?,
    Description=?,
    JobType=?,
    Status=?
WHERE ID=?
");

$stmt->bind_param(
    "issssssss",
    $id,
    $title,
    $company,
    $location,
    $salary,
    $reflink,
    $description,
    $JobType,
    $Status
    
    $stmt->execute();

header("Location: admin.php");
exit();
);
?>