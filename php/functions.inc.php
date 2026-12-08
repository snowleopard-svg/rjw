<?php
// functions.inc.php - database and helper functions used by save_resume.php and view_resumes.php

require_once "config.inc.php";

// connect to MySQL once and reuse the connection (PDO = PHP's database tool)
function getDb() {
    static $db = null;
    if ($db === null) {
        try {
            $db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                          DB_USER, DB_PASS);
            // make PDO throw an error instead of failing quietly
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            showFatal("Could not connect to the database. Is MySQL running and did you run resume_builder.sql? ("
                      . $e->getMessage() . ")");
        }
    }
    return $db;
}

// all resumes, newest first (just the columns the list page needs)
function loadResumes() {
    try {
        $stmt = getDb()->query("SELECT id, created_at, full_name, email, template, accent_color
                                FROM resumes ORDER BY id DESC");
        $list = array();
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $list[] = array(
                "id" => $row["id"],
                "createdAt" => substr($row["created_at"], 0, 16),   // drop the seconds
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

// one full resume with its schools, jobs and projects (false if there is none)
function findResume($id) {
    try {
        $db = getDb();
        // ? is a placeholder: PDO puts the value in safely (stops SQL injection)
        $stmt = $db->prepare("SELECT * FROM resumes WHERE id = ?");
        $stmt->execute(array($id));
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
        $stmt->execute(array($id));
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $resume["education"][] = array("school" => $row["school"], "degree" => $row["degree"],
                "start" => $row["start_month"], "end" => $row["end_month"],
                "gpa" => $row["gpa"], "course" => $row["coursework"]);
        }

        $stmt = $db->prepare("SELECT * FROM experience WHERE resume_id = ? ORDER BY id");
        $stmt->execute(array($id));
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $resume["experience"][] = array("company" => $row["company"], "role" => $row["role"],
                "start" => $row["start_month"], "end" => $row["end_month"],
                "bullets" => $row["bullets"]);
        }

        $stmt = $db->prepare("SELECT * FROM projects WHERE resume_id = ? ORDER BY id");
        $stmt->execute(array($id));
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $resume["projects"][] = array("name" => $row["name"], "link" => $row["link"],
                "description" => $row["description"]);
        }
        return $resume;
    } catch (PDOException $e) {
        showFatal("Could not read the resume. (" . $e->getMessage() . ")");
    }
}

// save a new resume (the same array shape the pages use) and return its new id
function addResume($resume) {
    $db = getDb();
    try {
        // a transaction = save everything or nothing (no half-saved resumes)
        $db->beginTransaction();

        $stmt = $db->prepare("INSERT INTO resumes
            (created_at, full_name, email, phone, location, linkedin, github, portfolio,
             template, accent_color, font_family, font_size, summary, skills)
            VALUES (NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute(array($resume["fullName"], $resume["email"], $resume["phone"],
            $resume["location"], $resume["linkedin"], $resume["github"], $resume["portfolio"],
            $resume["template"], $resume["accentColor"], $resume["fontFamily"],
            $resume["fontSize"], $resume["summary"], $resume["skills"]));
        $id = $db->lastInsertId();   // the id MySQL just gave this resume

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
        $db->rollBack();   // undo everything from this save
        showFatal("Could not save the resume. (" . $e->getMessage() . ")");
    }
}

// delete one resume (its schools, jobs and projects go with it: ON DELETE CASCADE)
function deleteResume($id) {
    try {
        $stmt = getDb()->prepare("DELETE FROM resumes WHERE id = ?");
        $stmt->execute(array($id));
    } catch (PDOException $e) {
        showFatal("Could not delete the resume. (" . $e->getMessage() . ")");
    }
}

// make text safe to print inside HTML (stops <script> tags from running)
function clean($text) {
    return htmlspecialchars($text, ENT_QUOTES, "UTF-8");
}

// read one text field from $_POST (empty text if it is missing)
function postText($name) {
    if (isset($_POST[$name]) && is_string($_POST[$name])) {
        return trim($_POST[$name]);
    }
    return "";
}

// read a field sent as name="x[]" (an array in $_POST)
function postList($name) {
    $list = array();
    if (isset($_POST[$name]) && is_array($_POST[$name])) {
        foreach ($_POST[$name] as $one) {
            $list[] = is_string($one) ? trim($one) : "";
        }
    }
    return $list;
}

// item number $i of a list, or "" if the list is shorter
function item($list, $i) {
    return isset($list[$i]) ? $list[$i] : "";
}

// join the parts that are not empty: array("BEng", "", "OTU") -> "BEng - OTU"
function joinParts($parts, $separator) {
    $used = array();
    foreach ($parts as $part) {
        if ($part != "") {
            $used[] = $part;
        }
    }
    return implode($separator, $used);
}

// "2024-09" -> "Sep 2024"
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

// the same three font choices as resume.js
function fontStack($key) {
    if ($key == "serif") {
        return 'Georgia, "Times New Roman", serif';
    } elseif ($key == "mono") {
        return '"Courier New", monospace';
    }
    return "Arial, Helvetica, sans-serif";
}

// top and bottom of every PHP page (same look as resume.html)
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
    // the big rounded panel, same as on the Resume Builder page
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

// show an error page and stop
function showFatal($message) {
    pageTop("Something went wrong", "Something went wrong");
    echo '<p class="resume-notice resume-notice-bad">' . clean($message) . "</p>\n";
    echo '<p class="resume-actions"><a class="resume-btn" href="../html/resume.html">Back to the resume builder</a></p>' . "\n";
    pageBottom();
    exit;
}
?>
