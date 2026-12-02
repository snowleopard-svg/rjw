<?php

$file = "tracker.json";

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    header("Content-Type: application/json");

    if (file_exists($file)) {
        echo file_get_contents($file);
    } else {
        echo "null"; 
    }
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $data = file_get_contents("php://input");
    $applications = json_decode($data, true);

    if ($applications === null) {
        http_response_code(400);
        echo "Invalid data";
        exit();
    }

    file_put_contents($file, json_encode($applications, JSON_PRETTY_PRINT));
    echo "Saved";
    exit();
}

?>