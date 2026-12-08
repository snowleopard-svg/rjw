<?php


require "db.php";



if ($_SERVER["REQUEST_METHOD"] === "GET") {
    header("Content-Type: application/json");

    $result = $conn->query("SELECT * FROM applications ORDER BY id");
    $applications = [];

   
    while ($row = $result->fetch_assoc()) {
        $applications[] = [
            "id" => (int) $row["id"],
            "company" => $row["company"],
            "role" => $row["role"],
            "location" => $row["location"] ?? "",
            "date" => $row["date_applied"] ?? "",
            "status" => $row["status"],
            "link" => $row["link"] ?? "",
            "notes" => $row["notes"] ?? ""
        ];
    }

    echo json_encode($applications);
    exit();
}



if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $applications = json_decode(file_get_contents("php://input"), true);

    if (!is_array($applications)) {
        http_response_code(400);
        echo "Invalid data";
        exit();
    }

    
    $conn->begin_transaction();
    $conn->query("DELETE FROM applications");

    $stmt = $conn->prepare(
        "INSERT INTO applications (id, company, role, location, date_applied, status, link, notes)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    foreach ($applications as $app) {
        $id = $app["id"];
        $company = $app["company"];
        $role = $app["role"];
        $location = $app["location"];
        $date = ($app["date"] === "") ? null : $app["date"]; 
        $status = $app["status"];
        $link = $app["link"];
        $notes = $app["notes"];

        $stmt->bind_param("isssssss", $id, $company, $role, $location, $date, $status, $link, $notes);
        $stmt->execute();
    }

    $conn->commit();
    echo "Saved";
    exit();
}

?>