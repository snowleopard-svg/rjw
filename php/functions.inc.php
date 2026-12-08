<?php
// functions.inc.php - database and helper functions used by save_resume.php and view_resumes.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "config.inc.php";

function currentUserId() {
    return isset($_SESSION["user_id"]) ? (int) $_SESSION["user_id"] : 0;
}

// connect to MySQL once and reuse the connection (PDO = PHP's database tool)
function getDb() {
    static $db = null;
    if ($db === null) {
        try {
            $db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                          DB_USER, DB_PASS);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            showFatal("Could not connect to the database. Is MySQL running and did you run resume_builder.sql? ("
                      . $e->getMessage() . ")");
        }
    }
    return $db;
}

// all resumes for this user, newest first
function loadResumes($userId) {
    try {
        $stmt = getDb()->prepare("SELECT id, created_at, full_name, email, template, accent_color
                                  FROM resumes WHERE user_id = ? ORDER BY id DESC");
        $stmt->execute(array((int)$userId));
        $list = array();
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $list[] = array(
                "id" => $row["id"],
                "createdAt" => substr($row["created_at"], 0, 16),
                "fullName" => $row["full_name"],
                "email" => $row["email"],
                "template" => $row["template"],
                "accentColor" => $row["accent_color"]
            );
        }
        return $list;
    } catch (PDOException $e) {
        showFatal("Could not read the resumes. (" . $e->getMessage() . ")");
    }
}

// one full resume owned by $userId with its schools, jobs and projects (false if not found)
function findResume($id, $userId) {
    try {
        $db = getDb();
        $stmt = $db->prepare("SELECT * FROM resumes WHERE id = ? AND user_id = ?");
        $stmt->execute(array((int)$id, (int)$userId));
        $r = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($r === false) {
            return false;
        }

        $resume = array(
            "id" => $r["id"],
            "createdAt" => substr($r["created_at"], 0, 16),
            "fullName" => $r["full_name"],
            "email" => $r["email"],
            "phone" => $r["phone"],
            "location" => $r["location"],
            "linkedin" => $r["linkedin"],
            "github" => $r["github"],
            "portfolio" => $r["portfolio"],
            "template" => $r["template"],
            "accentColor" => $r["accent_color"],
            "fontFamily" => $r["font_family"],
            "fontSize" => $r["font_size"],
            "summary" => $r["summary"],
            "skills" => $r["skills"],
            "education" => array(),
            "experience" => array(),
            "projects" => array()
        );

        $stmt = $db->prepare("SELECT * FROM education WHERE resume_id = ? ORDER BY id");
        $stmt->execute(array((int)$id));
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $resume["education"][] = array("school" => $row["school"], "degree" => $row["degree"],
                "start" => $row["start_month"], "end" => $row["end_month"],
                "gpa" => $row["gpa"], "course" => $row["coursework"]);
        }

        $stmt = $db->prepare("SELECT * FROM experience WHERE resume_id = ? ORDER BY id");
        $stmt->execute(array((int)$id));
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $resume["experience"][] = array("company" => $row["company"], "role" => $row["role"],
                "start" => $row["start_month"], "end" => $row["end_month"],
                "bullets" => $row["bullets"]);
        }

        $stmt = $db->prepare("SELECT * FROM projects WHERE resume_id = ? ORDER BY id");
        $stmt->execute(array((int)$id));
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $resume["projects"][] = array("name" => $row["name"], "link" => $row["link"],
                "description" => $row["description"]);
        }
        return $resume;
    } catch (PDOException $e) {
        showFatal("Could not read the resume. (" . $e->getMessage() . ")");
    }
}

// save a new resume for $userId and return its new id
function addResume($resume, $userId) {
    $db = getDb();
    try {
        $db->beginTransaction();

        $stmt = $db->prepare("INSERT INTO resumes
            (user_id, created_at, full_name, email, phone, location, linkedin, github, portfolio,
             template, accent_color, font_family, font_size, summary, skills)
            VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute(array((int)$userId, $resume["fullName"], $resume["email"], $resume["phone"],
            $resume["location"], $resume["linkedin"], $resume["github"], $resume["portfolio"],
            $resume["template"], $resume["accentColor"], $resume["fontFamily"],
            $resume["fontSize"], $resume["summary"], $resume["skills"]));
        $id = $db->lastInsertId();

        $stmt = $db->prepare("INSERT INTO education
            (resume_id, school, degree, start_month, end_month, gpa, coursework)
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($resume["education"] as $row) {
            $stmt->execute(array($id, $row["school"], $row["degree"], $row["start"],
                $row["end"], $row["gpa"], $row["course"]));
        }

        $stmt = $db->prepare("INSERT INTO experience
            (resume_id, company, role, start_month, end_month, bullets)
            VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($resume["experience"] as $row) {
            $stmt->execute(array($id, $row["company"], $row["role"], $row["start"],
                $row["end"], $row["bullets"]));
        }

        $stmt = $db->prepare("INSERT INTO projects (resume_id, name, link, description)
                              VALUES (?, ?, ?, ?)");
        foreach ($resume["projects"] as $row) {
            $stmt->execute(array($id, $row["name"], $row["link"], $row["description"]));
        }

        $db->commit();
        return $id;
    } catch (PDOException $e) {
        $db->rollBack();
        showFatal("Could not save the resume. (" . $e->getMessage() . ")");
    }
}

// delete one resume only if it belongs to $userId
function deleteResume($id, $userId) {
    try {
        $stmt = getDb()->prepare("DELETE FROM resumes WHERE id = ? AND user_id = ?");
        $stmt->execute(array((int)$id, (int)$userId));
    } catch (PDOException $e) {
        showFatal("Could not delete the resume. (" . $e->getMessage() . ")");
    }
}

function clean($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

function postText($name) {
    if (isset($_POST[$name]) && is_string($_POST[$name])) {
        return trim($_POST[$name]);
    }
    return "";
}

function postList($name) {
    $list = array();
    if (isset($_POST[$name]) && is_array($_POST[$name])) {
        foreach ($_POST[$name] as $one) {
            $list[] = is_string($one) ? trim($one) : "";
        }
    }
    return $list;
}

function item($list, $i) {
    return isset($list[$i]) ? $list[$i] : "";
}

function joinParts($parts, $separator) {
    $used = array();
    foreach ($parts as $part) {
        if ($part != "") {
            $used[] = $part;
        }
    }
    return implode($separator, $used);
}

function formatMonth($text) {
    $names = array("Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec");
    if ($text == "") {
        return "";
    }
    $pieces = explode("-", $text);
    return $names[(int)$pieces[1] - 1] . " " . $pieces[0];
}

function dateRange($start, $end, $noEndText) {
    if ($start == "") {
        return "";
    }
    return formatMonth($start) . " - " . ($end == "" ? $noEndText : formatMonth($end));
}

function fontStack($key) {
    if ($key == "serif") {
        return 'Georgia, "Times New Roman", serif';
    } elseif ($key == "mono") {
        return '"Courier New", monospace';
    }
    return "Arial, Helvetica, sans-serif";
}

function pageTop($title, $heading = "", $intro = "") {
    echo "<!DOCTYPE html>\n";
    echo '<html lang="en">' . "\n";
    echo "<head>\n";
    echo '    <meta charset="UTF-8">' . "\n";
    echo "    <title>" . clean($title) . "</title>\n";
    echo '    <link rel="stylesheet" href="../css/layout.css">' . "\n";
    echo '    <link rel="stylesheet" href="../css/resume.css">' . "\n";
    echo "</head>\n";
    echo "<body>\n";
    echo '<section id="resumeTab">' . "\n";
    if ($heading != "") {
        echo "<h2>" . clean($heading) . "</h2>\n";
    }
    if ($intro != "") {
        echo '<p class="tab-summary">' . clean($intro) . "</p>\n";
    }
    echo '<div class="resume-page">' . "\n";
    echo '<div class="resume-panel">' . "\n";
}

function pageBottom() {
    echo "</div>\n";
    echo "</div>\n";
    echo "</section>\n";
    echo "</body>\n";
    echo "</html>\n";
}

function showFatal($message) {
    pageTop("Something went wrong", "Something went wrong");
    echo '<p class="resume-notice resume-notice-bad">' . clean($message) . "</p>\n";
    echo '<p class="resume-actions"><a class="resume-btn" href="../html/resume.html">Back to the resume builder</a></p>' . "\n";
    pageBottom();
    exit;
}
?>