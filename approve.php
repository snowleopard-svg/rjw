<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "joblistings"
);

$id = $_GET['id'];

$stmt = $conn->prepare("
UPDATE joblistings
SET Status='Approved'
WHERE ID=?
");

$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admin.php");
exit();

?>