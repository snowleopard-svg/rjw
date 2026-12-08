<?php

session_start();
require "db.php";

$userId = isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    header("Content-Type: application/json");

    if ($userId <= 0) {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"]);
        exit();
    }

    $stmt = $conn->prepare("SELECT * FROM applications WHERE user_id = ? ORDER BY id");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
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

    if (count($applications) === 0) {
        $starters = [
            [
                "company" => "Sample Company",
                "role" => "Junior Web Developer",
                "location" => "Toronto, ON",
                "date_applied" => "2026-11-05",
                "status" => "applied",
                "link" => "",
                "notes" => "Follow up next week."
            ],
            [
                "company" => "Another Company",
                "role" => "IT Support Intern",
                "location" => "Remote",
                "date_applied" => "2026-10-28",
                "status" => "interview",
                "link" => "",
                "notes" => "Interview on Nov 12."
            ]
        ];

        $insertStmt = $conn->prepare(
            "INSERT INTO applications (user_id, company, role, location, date_applied, status, link, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        foreach ($starters as $item) {
            $insertStmt->bind_param(
                "isssssss",
                $userId,
                $item["company"],
                $item["role"],
                $item["location"],
                $item["date_applied"],
                $item["status"],
                $item["link"],
                $item["notes"]
            );
            $insertStmt->execute();
            $newId = (int) $conn->insert_id;

            $applications[] = [
                "id" => $newId,
                "company" => $item["company"],
                "role" => $item["role"],
                "location" => $item["location"],
                "date" => $item["date_applied"],
                "status" => $item["status"],
                "link" => $item["link"],
                "notes" => $item["notes"]
            ];
        }
    }

    echo json_encode($applications);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    header("Content-Type: application/json");

    if ($userId <= 0) {
        http_response_code(401);
        echo json_encode(["error" => "Unauthorized"]);
        exit();
    }

    $applications = json_decode(file_get_contents("php://input"), true);

    if (!is_array($applications)) {
        http_response_code(400);
        echo json_encode(["error" => "Invalid data"]);
        exit();
    }

    $conn->begin_transaction();

    try {
        $delStmt = $conn->prepare("DELETE FROM applications WHERE user_id = ?");
        $delStmt->bind_param("i", $userId);
        $delStmt->execute();

        $stmt = $conn->prepare(
            "INSERT INTO applications (id, user_id, company, role, location, date_applied, status, link, notes)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );

        foreach ($applications as $app) {
            $id = (int) $app["id"];
            $company = $app["company"] ?? "";
            $role = $app["role"] ?? "";
            $location = $app["location"] ?? "";
            $date = (empty($app["date"])) ? null : $app["date"];
            $status = $app["status"] ?? "Saved";
            $link = $app["link"] ?? "";
            $notes = $app["notes"] ?? "";

            $stmt->bind_param("iisssssss", $id, $userId, $company, $role, $location, $date, $status, $link, $notes);
            $stmt->execute();
        }

        $conn->commit();
        echo json_encode(["status" => "saved"]);
    } catch (Throwable $e) {
        $conn->rollback();
        http_response_code(500);
        echo json_encode(["error" => "Failed to save applications"]);
    }

    exit();
}