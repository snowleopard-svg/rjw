<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "joblistings"
);

$id = $_POST['id'];
$action = $_POST['action'];

if($action == "approve")
{
    $conn->query(
        "UPDATE joblistings
        SET Status='Approved'
        WHERE ID=$id"
    );
}

if($action == "reject")
{
    $conn->query(
        "UPDATE joblistings
        SET Status='Rejected'
        WHERE ID=$id"
    );
}

if($action == "delete")
{
    $conn->query(
        "DELETE FROM joblistings
        WHERE ID=$id"
    );
}

?>