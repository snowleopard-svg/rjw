<?php
// view_resumes.php - list of saved resumes, or one resume if the address has ?id=

require_once "functions.inc.php";

$userId = currentUserId();

// ---------- delete button (sent with POST, before any HTML is printed) ----------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($userId <= 0) {
        header("Location: ../html/login.html");
        exit;
    }
    if (isset($_POST["deleteId"])) {
        $deleteId = (int)$_POST["deleteId"];
        deleteResume($deleteId, $userId);
    }
    header("Location: view_resumes.php?deleted=1");
    exit;
}

// ---------- guest check (not logged in) ----------
if ($userId <= 0) {
    pageTop("Saved resumes", "Saved resumes", "Log in to view, open, or delete your saved resumes.");
    echo '<p class="resume-notice resume-notice-bad">Please log in to view your saved resumes.</p>' . "\n";
    echo '<p class="resume-actions">';
    echo '<a class="resume-btn resume-btn-primary" href="../html/login.html">Log in</a> ';
    echo '<a class="resume-btn" href="../html/resume.html">Back to resume builder</a>';
    echo "</p>\n";
    pageBottom();
    exit;
}

// the delete form (only shown on the "are you sure?" page)
function deleteForm($id) {
    echo '<form method="post" action="view_resumes.php" class="resume-actions">' . "\n";
    echo '    <input type="hidden" name="deleteId" value="' . clean($id) . '">' . "\n";
    echo '    <button type="submit" class="resume-btn resume-btn-danger">Yes, delete it</button>' . "\n";
    echo '    <a class="resume-btn" href="view_resumes.php?id=' . clean($id) . '">Cancel</a>' . "\n";
    echo "</form>\n";
}


/* ================= "ARE YOU SURE?" PAGE ================= */
if (isset($_GET["confirm"])) {
    $resume = findResume((int)$_GET["confirm"], $userId);
    if ($resume === false) {
        showFatal("That resume was not found.");
    }
    pageTop("Delete resume?", "Delete this resume?");
    echo '<p class="resume-notice resume-notice-bad">Delete the resume of ' . clean($resume["fullName"]) . '? This cannot be undone.</p>' . "\n";
    deleteForm($resume["id"]);
    pageBottom();
    exit;
}


/* ================= ONE RESUME ================= */
if (isset($_GET["id"])) {
    $resume = findResume((int)$_GET["id"], $userId);
    if ($resume === false) {
        showFatal("That resume was not found.");
    }

    pageTop($resume["fullName"] . " - Resume", "Your saved resume", "Saved on " . $resume["createdAt"]);

    if (isset($_GET["saved"])) {
        echo '<p class="resume-notice">Your resume was saved.</p>' . "\n";
    }
    echo '<p class="resume-actions">';
    echo '<a class="resume-btn" href="view_resumes.php">All saved resumes</a> ';
    echo '<a class="resume-btn resume-btn-primary" href="../html/resume.html">Build another resume</a>';
    echo "</p>\n";

    // same preview classes as the live preview, so it looks the same
    $style = "--accent: " . $resume["accentColor"] . "; font-family: " . fontStack($resume["fontFamily"]) .
             "; font-size: " . (int)$resume["fontSize"] . "px;";
    echo '<article class="resume-preview template-' . clean($resume["template"]) . '" style="' . clean($style) . '">' . "\n";

    $contact = joinParts(array($resume["email"], $resume["phone"], $resume["location"],
                               $resume["linkedin"], $resume["github"], $resume["portfolio"]), " | ");
    echo "<header>\n<h4>" . clean($resume["fullName"]) . "</h4>\n<p>" . clean($contact) . "</p>\n</header>\n";

    echo "<section>\n<h5>Summary</h5>\n<p>" . clean($resume["summary"]) . "</p>\n</section>\n";

    echo "<section>\n<h5>Education</h5>\n";
    foreach ($resume["education"] as $row) {
        echo '<div class="resume-item">' . "\n";
        echo '<p class="resume-item-title">' . clean(joinParts(array($row["degree"], $row["school"]), " - ")) . "</p>\n";
        $gpaText = ($row["gpa"] == "") ? "" : "GPA " . $row["gpa"];
        $details = joinParts(array(dateRange($row["start"], $row["end"], ""), $gpaText), " | ");
        if ($details != "") {
            echo '<p class="resume-item-dates">' . clean($details) . "</p>\n";
        }
        if ($row["course"] != "") {
            echo "<p>Courses: " . clean($row["course"]) . "</p>\n";
        }
        echo "</div>\n";
    }
    echo "</section>\n";

    if (count($resume["experience"]) > 0) {
        echo "<section>\n<h5>Experience</h5>\n";
        foreach ($resume["experience"] as $row) {
            echo '<div class="resume-item">' . "\n";
            echo '<p class="resume-item-title">' . clean(joinParts(array($row["role"], $row["company"]), " - ")) . "</p>\n";
            echo '<p class="resume-item-dates">' . clean(dateRange($row["start"], $row["end"], "Present")) . "</p>\n";
            // one bullet per line
            echo "<ul>\n";
            foreach (explode("\n", $row["bullets"]) as $line) {
                if (trim($line) != "") {
                    echo "<li>" . clean(trim($line)) . "</li>\n";
                }
            }
            echo "</ul>\n</div>\n";
        }
        echo "</section>\n";
    }

    if (count($resume["projects"]) > 0) {
        echo "<section>\n<h5>Projects</h5>\n";
        foreach ($resume["projects"] as $row) {
            echo '<div class="resume-item">' . "\n";
            echo '<p class="resume-item-title">' . clean($row["name"]) . "</p>\n";
            if ($row["link"] != "") {
                echo '<p class="resume-item-dates">' . clean($row["link"]) . "</p>\n";
            }
            if ($row["description"] != "") {
                echo "<p>" . clean($row["description"]) . "</p>\n";
            }
            echo "</div>\n";
        }
        echo "</section>\n";
    }

    if ($resume["skills"] != "") {
        echo "<section>\n<h5>Skills</h5>\n<p>" . clean($resume["skills"]) . "</p>\n</section>\n";
    }
    echo "</article>\n";

    echo '<p class="resume-actions resume-actions-after"><a class="resume-btn resume-btn-danger" href="view_resumes.php?confirm=' . clean($resume["id"]) . '">Delete this resume</a></p>' . "\n";
    pageBottom();
    exit;
}


/* ================= LIST OF ALL RESUMES ================= */
$list = loadResumes($userId);
pageTop("Saved resumes", "Saved resumes", "Open a resume to see it again, or delete the ones you no longer need.");

if (isset($_GET["deleted"])) {
    echo '<p class="resume-notice">The resume was deleted.</p>' . "\n";
}
echo '<p class="resume-actions"><a class="resume-btn resume-btn-primary" href="../html/resume.html">Build a new resume</a></p>' . "\n";

if (count($list) == 0) {
    echo '<p class="resume-empty-card">Nothing saved yet. Build your first resume and press Save.</p>' . "\n";
} else {
    echo '<div class="resume-table-card">' . "\n";
    echo "<table>\n";
    echo "<caption>Your saved resumes</caption>\n";
    echo "<thead>\n<tr>";
    echo '<th scope="col">Name</th><th scope="col">Email</th><th scope="col">Template</th>';
    echo '<th scope="col">Saved on</th><th scope="col">Actions</th>';
    echo "</tr>\n</thead>\n<tbody>\n";
    // loadResumes() already gives the newest first
    foreach ($list as $row) {
        echo "<tr>";
        echo "<td>" . clean($row["fullName"]) . "</td>";
        echo "<td>" . clean($row["email"]) . "</td>";
        echo '<td><span class="resume-swatch" style="background: ' . clean($row["accentColor"]) . ';"></span> ' . clean($row["template"]) . "</td>";
        echo "<td>" . clean($row["createdAt"]) . "</td>";
        echo '<td><a class="resume-btn resume-btn-small" href="view_resumes.php?id=' . clean($row["id"]) . '">View</a> ';
        echo '<a class="resume-btn resume-btn-small resume-btn-danger" href="view_resumes.php?confirm=' . clean($row["id"]) . '">Delete</a></td>';
        echo "</tr>\n";
    }
    echo "</tbody>\n</table>\n";
    echo "</div>\n";
}

pageBottom();
?>