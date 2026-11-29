<?php

$title = $_POST['title'];
$company = $_POST['company'];
$location = $_POST['location'];
$salary = $_POST['salary']

$job = [
    "title" => $title,
    "company" => $company,
    "location" => $location,
    "salary" => $salary
];

$file = "jobs.json";

$jobs = [];

if (file_exists($file)) {
    $jobs = json_decode(file_get_contents($file), true);
}

$jobs[] = $job;

file_put_contents($file, json_encode($jobs, JSON_PRETTY_PRINT));

header("Location: index.php");
exit();

?>