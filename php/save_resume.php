<?php
// save_resume.php - receives the form (POST), checks it again, saves it in the MySQL database

require_once "functions.inc.php";

// only accept data sent with POST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../html/resume.html");
    exit;
}

// the same patterns as resume.js, now written for PHP
$patterns = array(
    "email" => '/^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/',
    "phone" => '/^[0-9]{3}-[0-9]{3}-[0-9]{4}$/',
    "city" => '/^[^,]+,\s?[A-Za-z]{2,}$/',
    "linkedin" => '/^https?:\/\/(www\.)?linkedin\.com\/in\/[A-Za-z0-9_%\-]+\/?$/',
    "github" => '/^https?:\/\/(www\.)?github\.com\/[A-Za-z0-9\-]+\/?$/',
    "url" => '/^https?:\/\/[A-Za-z0-9.\-]+\.[A-Za-z]{2,}(\/.*)?$/',
    "month" => '/^[0-9]{4}-(0[1-9]|1[0-2])$/',
    "color" => '/^#[0-9a-fA-F]{6}$/'
);

/* ---------- 1. read everything ---------- */
$template = postText("template");
$accent = postText("accentColor");
$font = postText("fontFamily");
$fontSize = postText("fontSize");

$fullName = postText("fullName");
$email = postText("email");
$phone = postText("phone");
$location = postText("location");
$linkedin = postText("linkedin");
$github = postText("github");
$portfolio = postText("portfolio");
$summary = postText("summary");
$skills = postText("skills");

// name="school[]" in the form arrives as the array $_POST["school"]
$schools = postList("school");
$degrees = postList("degree");
$eduStarts = postList("eduStart");
$eduEnds = postList("eduEnd");
$gpas = postList("gpa");
$courses = postList("coursework");

$companies = postList("company");
$roles = postList("role");
$expStarts = postList("expStart");
$expEnds = postList("expEnd");
$expBullets = postList("expBullets");

$projectNames = postList("projectName");
$projectLinks = postList("projectLink");
$projectDescriptions = postList("projectDescription");


/* ---------- 2. check everything (same rules as resume.js) ---------- */
$errors = array();

if ($template != "classic" && $template != "modern" && $template != "compact" && $template != "plain") {
    $errors[] = "Choose one of the templates.";
}
if (!preg_match($patterns["color"], $accent)) {
    $errors[] = "The accent color is not valid.";
}
if ($font != "serif" && $font != "sans" && $font != "mono") {
    $errors[] = "Choose one of the fonts.";
}
if ($fontSize != "13" && $fontSize != "14" && $fontSize != "16") {
    $errors[] = "Choose one of the text sizes.";
}

if (strlen($fullName) < 2 || strlen($fullName) > 60) {
    $errors[] = "Enter your full name (2 to 60 characters).";
}
if (!preg_match($patterns["email"], $email)) {
    $errors[] = "Enter a full email address like jane@example.com.";
}
if (!preg_match($patterns["phone"], $phone)) {
    $errors[] = "Phone: use the format 905-555-0123.";
}
if (!preg_match($patterns["city"], $location)) {
    $errors[] = "Location: use the format City, Province like Oshawa, ON.";
}
if ($linkedin != "" && !preg_match($patterns["linkedin"], $linkedin)) {
    $errors[] = "LinkedIn: use a link like https://www.linkedin.com/in/yourname.";
}
if ($github != "" && !preg_match($patterns["github"], $github)) {
    $errors[] = "GitHub: use a link like https://github.com/yourname.";
}
if ($portfolio != "" && !preg_match($patterns["url"], $portfolio)) {
    $errors[] = "Portfolio: use a full web address starting with https://.";
}
if (strlen($email) > 200 || strlen($location) > 200 || strlen($linkedin) > 200 ||
    strlen($github) > 200 || strlen($portfolio) > 200) {
    $errors[] = "Keep every one-line field under 200 characters.";
}
if (strlen($summary) < 30 || strlen($summary) > 600) {
    $errors[] = "Summary: write 30 to 600 characters.";
}
if (strlen($skills) > 300) {
    $errors[] = "Keep your skills under 300 characters.";
}

// education: the first school is required, extra ones only if started
$educationRows = array();
for ($i = 0; $i < count($schools); $i++) {
    $where = "School " . ($i + 1) . ": ";
    $school = $schools[$i];
    $degree = item($degrees, $i);
    $start = item($eduStarts, $i);
    $end = item($eduEnds, $i);
    $gpa = item($gpas, $i);
    $course = item($courses, $i);

    $started = ($school != "" || $degree != "");
    if ($i == 0 || $started) {
        if ($school == "") {
            $errors[] = $where . "Enter the school name.";
        }
        if ($degree == "") {
            $errors[] = $where . "Enter your degree or program.";
        }
        if (!preg_match($patterns["month"], $start)) {
            $errors[] = $where . "Choose a start month.";
        }
        if (!preg_match($patterns["month"], $end)) {
            $errors[] = $where . "Choose an end or expected month.";
        }
        if (preg_match($patterns["month"], $start) && preg_match($patterns["month"], $end) && strcmp($end, $start) < 0) {
            $errors[] = $where . "The end date must come after the start date.";
        }
        if ($gpa != "" && (!is_numeric($gpa) || $gpa < 0 || $gpa > 4.3)) {
            $errors[] = $where . "GPA must be a number from 0 to 4.3.";
        }
        if (strlen($school) > 200 || strlen($degree) > 200 || strlen($course) > 200) {
            $errors[] = $where . "Keep every field under 200 characters.";
        }
        $educationRows[] = array("school" => $school, "degree" => $degree, "start" => $start,
                                 "end" => $end, "gpa" => $gpa, "course" => $course);
    }
}

// experience: optional, but a started job needs company, role and start month
$experienceRows = array();
for ($i = 0; $i < count($companies); $i++) {
    $where = "Job " . ($i + 1) . ": ";
    $company = $companies[$i];
    $role = item($roles, $i);
    $start = item($expStarts, $i);
    $end = item($expEnds, $i);
    $bullets = item($expBullets, $i);

    $started = ($company != "" || $role != "" || $start != "" || $end != "" || $bullets != "");
    if ($started) {
        if ($company == "") {
            $errors[] = $where . "Enter the company.";
        }
        if ($role == "") {
            $errors[] = $where . "Enter your role.";
        }
        if (!preg_match($patterns["month"], $start)) {
            $errors[] = $where . "Choose a start month.";
        }
        if ($end != "" && !preg_match($patterns["month"], $end)) {
            $errors[] = $where . "The end month is not valid.";
        }
        if (preg_match($patterns["month"], $start) && preg_match($patterns["month"], $end) && strcmp($end, $start) < 0) {
            $errors[] = $where . "The end date must come after the start date.";
        }
        if (strlen($company) > 200 || strlen($role) > 200 || strlen($bullets) > 1500) {
            $errors[] = $where . "One of the fields is too long.";
        }
        $experienceRows[] = array("company" => $company, "role" => $role, "start" => $start,
                                  "end" => $end, "bullets" => $bullets);
    }
}

// projects
$projectRows = array();
for ($i = 0; $i < count($projectNames); $i++) {
    $where = "Project " . ($i + 1) . ": ";
    $name = $projectNames[$i];
    $link = item($projectLinks, $i);
    $description = item($projectDescriptions, $i);

    $started = ($name != "" || $link != "" || $description != "");
    if ($started) {
        if ($name == "") {
            $errors[] = $where . "Enter the project name.";
        }
        if ($link != "" && !preg_match($patterns["url"], $link)) {
            $errors[] = $where . "Use a full web address starting with https://.";
        }
        if (strlen($name) > 200 || strlen($link) > 200 || strlen($description) > 600) {
            $errors[] = $where . "One of the fields is too long.";
        }
        $projectRows[] = array("name" => $name, "link" => $link, "description" => $description);
    }
}


/* ---------- 3. problems: show them and stop ---------- */
if (count($errors) > 0) {
    pageTop("Please fix your resume", "Please fix your resume");
    echo '<div class="resume-notice resume-notice-bad">' . "\n";
    echo "<p>Your resume was not saved. Please fix these problems:</p>\n<ul>\n";
    foreach ($errors as $error) {
        echo "<li>" . clean($error) . "</li>\n";
    }
    echo "</ul>\n";
    echo "</div>\n";
    echo '<p class="resume-actions"><a class="resume-btn resume-btn-primary" href="javascript:history.back()">Go back and fix them</a></p>' . "\n";
    pageBottom();
    exit;
}

$userId = currentUserId();
if ($userId <= 0) {
    pageTop("Log in to save", "Log in to save your resume");
    echo '<p class="resume-notice resume-notice-bad">You can preview and edit your resume as a guest, but you need to log in to save it to your account.</p>' . "\n";
    echo '<p class="resume-actions">';
    echo '<a class="resume-btn resume-btn-primary" href="../html/login.html">Log in</a> ';
    echo '<a class="resume-btn" href="javascript:history.back()">Back to editor</a>';
    echo "</p>\n";
    pageBottom();
    exit;
}


/* ---------- 4. no problems: save to the database ---------- */
$resumeId = addResume(array(
    "fullName" => $fullName,
    "email" => $email,
    "phone" => $phone,
    "location" => $location,
    "linkedin" => $linkedin,
    "github" => $github,
    "portfolio" => $portfolio,
    "template" => $template,
    "accentColor" => $accent,
    "fontFamily" => $font,
    "fontSize" => (int)$fontSize,
    "summary" => $summary,
    "skills" => $skills,
    "education" => $educationRows,
    "experience" => $experienceRows,
    "projects" => $projectRows
), $userId);

// send the browser to the page that shows the saved resume
header("Location: view_resumes.php?id=" . $resumeId . "&saved=1");
exit;
?>
