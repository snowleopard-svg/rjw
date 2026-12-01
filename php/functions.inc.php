<?php
// functions.inc.php - small helpers used by save_resume.php and view_resumes.php

require_once "config.inc.php";

// read every saved resume from the JSON file (we get back an array of resumes)
function loadResumes() {
    if (!file_exists(DATAFILE)) {
        return array();
    }
    $text = file_get_contents(DATAFILE);
    if (trim($text) == "") {
        return array();
    }
    $list = json_decode($text, true);   // true = give back arrays
    if (!is_array($list)) {
        showFatal("The file " . DATAFILE . " is damaged, so nothing was changed.");
    }
    return $list;
}

// write the whole list of resumes back to the JSON file
function saveResumes($list) {
    $text = json_encode($list, JSON_PRETTY_PRINT);
    if (file_put_contents(DATAFILE, $text, LOCK_EX) === false) {
        showFatal("Could not write " . DATAFILE . ". Check that the folder allows writing.");
    }
}

// find one resume by its id (false if there is none)
function findResume($list, $id) {
    foreach ($list as $resume) {
        if ($resume["id"] == $id) {
            return $resume;
        }
    }
    return false;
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
function pageTop($title) {
    echo "<!DOCTYPE html>\n";
    echo '<html lang="en">' . "\n";
    echo "<head>\n";
    echo '    <meta charset="UTF-8">' . "\n";
    echo "    <title>" . clean($title) . "</title>\n";
    echo '    <link rel="stylesheet" href="../css/layout.css">' . "\n";
    echo '    <link rel="stylesheet" href="../css/resume.css">' . "\n";
    echo "</head>\n";
    echo "<body>\n";
    echo '<header class="site-header">' . "\n";
    echo '    <div class="brand">RJW Career Platform</div>' . "\n";
    echo '    <nav class="nav-links">' . "\n";
    echo '        <a href="../html/shell.html" class="nav-link">Home</a>' . "\n";
    echo '        <a href="../html/resume.html" class="nav-link nav-link--active">Resume Builder</a>' . "\n";
    echo '        <a href="jobboard.php" class="nav-link">Job Board</a>' . "\n";
    echo '        <a href="../html/tracker.html" class="nav-link">Application Tracker</a>' . "\n";
    echo '    </nav>' . "\n";
    echo '</header>' . "\n";
    echo '<section id="resumeTab">' . "\n";
    echo '<div class="resume-page">' . "\n";
}

function pageBottom() {
    echo "</div>\n";
    echo "</section>\n";
    echo "</body>\n";
    echo "</html>\n";
}

// show an error page and stop
function showFatal($message) {
    pageTop("Something went wrong");
    echo '<p class="resume-notice resume-notice-bad">' . clean($message) . "</p>\n";
    echo '<p class="resume-links"><a href="../html/resume.html">Back to the resume builder</a></p>' . "\n";
    pageBottom();
    exit;
}
?>
