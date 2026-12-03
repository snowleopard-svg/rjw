<?php
// view_resumes.php - list of saved resumes, or one resume if the address has ?id=

require_once "functions.inc.php";

$list = loadResumes();

//  delete button (sent with POST, before any HTML is printed) 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["deleteId"])) {
        $deleteId = (int)$_POST["deleteId"];
        // keep every resume except the one being deleted
        $kept = array();
        foreach ($list as $resume) {
            if ($resume["id"] != $deleteId) {
                $kept[] = $resume;
            }
        }
        saveResumes($kept);
    }
    header("Location: view_resumes.php?deleted=1");
    exit;
}

// a small delete form (used in the list and on the single page)
function deleteForm($id) {
    echo '<form method="post" action="view_resumes.php" onsubmit="return confirm(\'Delete this resume?\');">' . "\n";
    echo '    <input type="hidden" name="deleteId" value="' . clean($id) . '">' . "\n";
    echo '    <button type="submit">Delete</button>' . "\n";
    echo "</form>\n";
}


/*  ONE RESUME  */
if (isset($_GET["id"])) {
    $resume = findResume($list, (int)$_GET["id"]);
    if ($resume === false) {
        showFatal("That resume was not found.");
    }

    pageTop($resume["fullName"] . " - Resume");

    if (isset($_GET["saved"])) {
        echo '<p class="resume-notice">Your resume was saved.</p>' . "\n";
    }
    echo '<p class="resume-links"><a href="view_resumes.php">All saved resumes</a> | ';
    echo '<a href="../html/resume.html">Build another resume</a></p>' . "\n";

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

    echo "<p></p>\n";
    deleteForm($resume["id"]);
    pageBottom();
    exit;
}


/*  LIST OF ALL RESUMES  */
pageTop("Saved resumes");

if (isset($_GET["deleted"])) {
    echo '<p class="resume-notice">The resume was deleted.</p>' . "\n";
}
echo "<h2>Saved resumes</h2>\n";
echo '<p class="resume-links"><a href="resume.html">Build a new resume</a></p>' . "\n";

if (count($list) == 0) {
    echo '<p class="tab-summary">Nothing saved yet.</p>' . "\n";
} else {
    echo "<table>\n";
    echo "<caption>Your saved resumes</caption>\n";
    echo "<thead>\n<tr>";
    echo '<th scope="col">Name</th><th scope="col">Email</th><th scope="col">Template</th>';
    echo '<th scope="col">Saved on</th><th scope="col">Actions</th>';
    echo "</tr>\n</thead>\n<tbody>\n";
    // newest first
    foreach (array_reverse($list) as $row) {
        echo "<tr>";
        echo "<td>" . clean($row["fullName"]) . "</td>";
        echo "<td>" . clean($row["email"]) . "</td>";
        echo "<td>" . clean($row["template"]) . "</td>";
        echo "<td>" . clean($row["createdAt"]) . "</td>";
        echo '<td><a href="view_resumes.php?id=' . clean($row["id"]) . '">View</a> ';
        deleteForm($row["id"]);
        echo "</td>";
        echo "</tr>\n";
    }
    echo "</tbody>\n</table>\n";
}

pageBottom();
?>