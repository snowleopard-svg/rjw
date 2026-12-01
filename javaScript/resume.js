/* resume.js - Resume Builder tab
   1. Live preview   2. "Add another" buttons   3. Form validation
   (Chapter numbers in the comments show where we learned it.) */

// wait until the page is loaded
document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("#resumeForm");
    const preview = document.querySelector("#resumePreview");
    const submitBtn = document.querySelector("#resumeSubmitBtn");
    let entryCount = 1;   // makes the ids of added entries unique

    const MONTHS = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                    "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

    // a font stack for each choice in the Font list
    const FONTS = {
        serif: 'Georgia, "Times New Roman", serif',
        sans: 'Arial, Helvetica, sans-serif',
        mono: '"Courier New", monospace'
    };

    // regular expressions for the format checks
    const PATTERNS = {
        email: /^[A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,}$/,
        phone: /^[0-9]{3}-[0-9]{3}-[0-9]{4}$/,
        city: /^[^,]+,\s?[A-Za-z]{2,}$/,
        linkedin: /^https?:\/\/(www\.)?linkedin\.com\/in\/[A-Za-z0-9_%\-]+\/?$/,
        github: /^https?:\/\/(www\.)?github\.com\/[A-Za-z0-9\-]+\/?$/,
        url: /^https?:\/\/[A-Za-z0-9.\-]+\.[A-Za-z]{2,}(\/.*)?$/
    };


    /* ============ SMALL HELPERS ============ */

    // value of a single field, without spaces at the start or end
    function value(id) {
        return document.getElementById(id).value.trim();
    }

    // value of a field inside one entry (one school, job or project)
    function fieldValue(entry, name) {
        return entry.querySelector('[name="' + name + '"]').value.trim();
    }

    // create an element with text in it (textContent, not innerHTML)
    function makeElement(tag, text, className) {
        const element = document.createElement(tag);
        element.textContent = text;
        if (className) {
            element.className = className;
        }
        return element;
    }

    // join the parts that are not empty: ["BEng", "", "OTU"] -> "BEng - OTU"
    function joinParts(parts, separator) {
        const used = [];
        for (let part of parts) {
            if (part !== "") {
                used.push(part);
            }
        }
        return used.join(separator);
    }

    // "2024-09" -> "Sep 2024"
    function formatMonth(text) {
        if (text === "") {
            return "";
        }
        const pieces = text.split("-");
        return MONTHS[Number(pieces[1]) - 1] + " " + pieces[0];
    }

    function dateRange(start, end, noEndText) {
        if (start === "") {
            return "";
        }
        return formatMonth(start) + " - " + (end === "" ? noEndText : formatMonth(end));
    }

    // is this text a number?
    function isNumeric(n) {
        return !isNaN(parseFloat(n)) && isFinite(n);
    }


    /* ============ 1. LIVE PREVIEW ============ */

    // fill one element, or show the gray placeholder if there is nothing to show
    function setText(element, text, placeholder) {
        if (text === "") {
            element.textContent = placeholder;
            element.classList.add("resume-empty");
        } else {
            element.textContent = text;
            element.classList.remove("resume-empty");
        }
    }

    // put a list of finished items into a preview section
    function fillSection(id, items, placeholder) {
        const box = document.getElementById(id);
        box.textContent = "";
        if (items.length === 0) {
            box.appendChild(makeElement("p", placeholder, "resume-empty"));
        }
        for (let item of items) {
            box.appendChild(item);
        }
    }

    function buildEducation() {
        const items = [];
        for (let entry of document.querySelectorAll("#resumeEducationEntries .resume-entry")) {
            const school = fieldValue(entry, "school[]");
            const degree = fieldValue(entry, "degree[]");
            if (school === "" && degree === "") {
                continue;
            }
            const item = document.createElement("div");
            item.className = "resume-item";
            item.appendChild(makeElement("p", joinParts([degree, school], " - "), "resume-item-title"));

            const dates = dateRange(fieldValue(entry, "eduStart[]"), fieldValue(entry, "eduEnd[]"), "");
            const gpa = fieldValue(entry, "gpa[]");
            const details = joinParts([dates, gpa === "" ? "" : "GPA " + gpa], " | ");
            if (details !== "") {
                item.appendChild(makeElement("p", details, "resume-item-dates"));
            }
            const courses = fieldValue(entry, "coursework[]");
            if (courses !== "") {
                item.appendChild(makeElement("p", "Courses: " + courses));
            }
            items.push(item);
        }
        return items;
    }

    function buildExperience() {
        const items = [];
        for (let entry of document.querySelectorAll("#resumeExperienceEntries .resume-entry")) {
            const company = fieldValue(entry, "company[]");
            const role = fieldValue(entry, "role[]");
            if (company === "" && role === "") {
                continue;
            }
            const item = document.createElement("div");
            item.className = "resume-item";
            item.appendChild(makeElement("p", joinParts([role, company], " - "), "resume-item-title"));

            const dates = dateRange(fieldValue(entry, "expStart[]"), fieldValue(entry, "expEnd[]"), "Present");
            if (dates !== "") {
                item.appendChild(makeElement("p", dates, "resume-item-dates"));
            }
            // one bullet per line of the textarea
            const list = document.createElement("ul");
            for (let line of fieldValue(entry, "expBullets[]").split("\n")) {
                if (line.trim() !== "") {
                    list.appendChild(makeElement("li", line.trim()));
                }
            }
            if (list.children.length > 0) {
                item.appendChild(list);
            }
            items.push(item);
        }
        return items;
    }

    function buildProjects() {
        const items = [];
        for (let entry of document.querySelectorAll("#resumeProjectEntries .resume-entry")) {
            const name = fieldValue(entry, "projectName[]");
            if (name === "") {
                continue;
            }
            const item = document.createElement("div");
            item.className = "resume-item";
            item.appendChild(makeElement("p", name, "resume-item-title"));
            const link = fieldValue(entry, "projectLink[]");
            if (link !== "") {
                item.appendChild(makeElement("p", link, "resume-item-dates"));
            }
            const description = fieldValue(entry, "projectDescription[]");
            if (description !== "") {
                item.appendChild(makeElement("p", description));
            }
            items.push(item);
        }
        return items;
    }

    function updatePreview() {
        // template, color, font and size
        const template = form.querySelector('input[name="template"]:checked').value;
        preview.className = "resume-preview template-" + template;
        preview.style.setProperty("--accent", document.getElementById("resumeAccent").value);
        preview.style.fontFamily = FONTS[document.getElementById("resumeFont").value];
        preview.style.fontSize = document.getElementById("resumeFontSize").value + "px";

        // name and contact line
        setText(document.getElementById("resumePrevName"), value("resumeName"), "Your name");
        const contact = joinParts([value("resumeEmail"), value("resumePhone"), value("resumeLocation"),
                                   value("resumeLinkedin"), value("resumeGithub"), value("resumePortfolio")], " | ");
        setText(document.getElementById("resumePrevContact"), contact, "email | phone | city | links");

        // summary and the character counter
        setText(document.getElementById("resumePrevSummary"), value("resumeSummary"), "Your summary will appear here.");
        document.getElementById("resumeSummaryCount").textContent = document.getElementById("resumeSummary").value.length;

        // education, experience, projects
        fillSection("resumePrevEducation", buildEducation(), "Your schools will appear here.");
        fillSection("resumePrevExperience", buildExperience(), "Your jobs will appear here.");
        fillSection("resumePrevProjects", buildProjects(), "Your projects will appear here.");

        setText(document.getElementById("resumePrevSkills"), value("resumeSkills"), "Your skills will appear here.");
    }

    // Event delegation: ONE listener on the form hears every field inside it.
    // "input" fires on every keystroke, "change" covers pickers and lists.
    form.addEventListener("input", updatePreview);

    // when the user edits a field that was marked wrong, remove its red border and message
    // (also on "change", because browser autofill and paste sometimes only send that one)
    function clearFieldProblem(e) {
        if (e.target.classList.contains("resume-invalid")) {
            e.target.classList.remove("resume-invalid");
            const message = e.target.parentNode.querySelector(".resume-error");
            if (message) {
                message.parentNode.removeChild(message);
            }
        }
    }
    form.addEventListener("input", clearFieldProblem);
    form.addEventListener("change", clearFieldProblem);
    form.addEventListener("change", updatePreview);


    /* ============ 2. ADD / REMOVE ENTRIES ============ */

    // number the entries again: School 1, School 2 ...
    function renumber(box) {
        const entries = box.querySelectorAll(".resume-entry");
        for (let i = 0; i < entries.length; i++) {
            entries[i].querySelector("h5").textContent = box.dataset.label + " " + (i + 1);
        }
    }

    // copy the first entry, empty it, and give its fields new ids
    function addEntry(box) {
        entryCount++;
        const copy = box.querySelector(".resume-entry").cloneNode(true);

        for (let field of copy.querySelectorAll("input, textarea")) {
            field.value = "";
            field.id = field.id + "_" + entryCount;
            field.classList.remove("resume-invalid");
        }
        for (let label of copy.querySelectorAll("label")) {
            label.htmlFor = label.htmlFor + "_" + entryCount;
        }
        // extra entries are optional, so remove the stars and old error messages
        for (let extra of copy.querySelectorAll(".resume-required, .resume-error")) {
            extra.parentNode.removeChild(extra);
        }

        const removeBtn = document.createElement("button");
        removeBtn.type = "button";
        removeBtn.className = "resume-remove";
        removeBtn.textContent = "Remove";
        copy.appendChild(removeBtn);

        box.appendChild(copy);
        renumber(box);
    }

    // loop over a NodeList and add a listener to each button
    for (let button of document.querySelectorAll(".resume-add")) {
        button.addEventListener("click", function () {
            addEntry(document.getElementById(button.dataset.target));
        });
    }

    // event delegation again: each box listens for clicks on its Remove buttons
    for (let box of document.querySelectorAll(".resume-entries")) {
        box.addEventListener("click", function (e) {
            if (e.target.classList.contains("resume-remove")) {
                box.removeChild(e.target.parentNode);
                renumber(box);
                updatePreview();
            }
        });
    }

    // Clear form button: the first click asks "are you sure?", the second click clears
    const clearBtn = document.querySelector("#resumeClearBtn");
    let clearArmed = false;

    function disarmClear() {
        clearArmed = false;
        clearBtn.textContent = "Clear form";
    }
    form.addEventListener("input", disarmClear);       // typing cancels the question
    clearBtn.addEventListener("blur", disarmClear);    // so does clicking somewhere else

    clearBtn.addEventListener("click", function () {
        if (!clearArmed) {
            clearArmed = true;
            clearBtn.textContent = "Click again to erase everything";
            return;
        }
        disarmClear();
        form.reset();
        for (let box of document.querySelectorAll(".resume-entries")) {
            const entries = box.querySelectorAll(".resume-entry");
            for (let i = entries.length - 1; i >= 1; i--) {
                box.removeChild(entries[i]);
            }
        }
        clearProblems();
        updatePreview();
    });


    /* ============ 3. VALIDATION ============ */

    function clearProblems() {
        for (let message of form.querySelectorAll(".resume-error")) {
            message.parentNode.removeChild(message);
        }
        for (let field of form.querySelectorAll(".resume-invalid")) {
            field.classList.remove("resume-invalid");
        }
        document.getElementById("resumeErrorBox").style.display = "none";
    }

    // show every problem: red field + message next to it + a list at the top
    function showProblems(problems) {
        const list = document.getElementById("resumeErrorList");
        list.textContent = "";

        for (let problem of problems) {
            problem.field.classList.add("resume-invalid");
            problem.field.parentNode.appendChild(makeElement("span", problem.message, "resume-error"));
            list.appendChild(makeElement("li", problem.where + problem.message));
        }

        const title = problems.length === 1 ? "Please fix 1 problem:" : "Please fix " + problems.length + " problems:";
        document.getElementById("resumeErrorTitle").textContent = title;
        document.getElementById("resumeErrorBox").style.display = "block";
        problems[0].field.focus();
    }

    // handle the submit event and stop the form if something is wrong
    form.addEventListener("submit", function (e) {
        clearProblems();
        const problems = [];

        function problem(field, message, where) {
            problems.push({ field: field, message: message, where: where || "" });
        }

        // ---- personal information: required + format ----
        const name = document.getElementById("resumeName");
        if (name.value.trim().length < 2 || name.value.trim().length > 60) {
            problem(name, "Enter your full name (2 to 60 characters).");
        }
        const email = document.getElementById("resumeEmail");
        if (!PATTERNS.email.test(email.value.trim())) {
            problem(email, "Enter a full email address like jane@example.com.");
        }
        const phone = document.getElementById("resumePhone");
        if (!PATTERNS.phone.test(phone.value.trim())) {
            problem(phone, "Use the format 905-555-0123.");
        }
        const city = document.getElementById("resumeLocation");
        if (!PATTERNS.city.test(city.value.trim())) {
            problem(city, "Use the format City, Province like Oshawa, ON.");
        }

        // optional links: only checked when something is typed
        const linkChecks = [
            ["resumeLinkedin", PATTERNS.linkedin, "Use a link like https://www.linkedin.com/in/yourname."],
            ["resumeGithub", PATTERNS.github, "Use a link like https://github.com/yourname."],
            ["resumePortfolio", PATTERNS.url, "Use a full web address starting with https://."]
        ];
        for (let check of linkChecks) {
            const field = document.getElementById(check[0]);
            if (field.value.trim() !== "" && !check[1].test(field.value.trim())) {
                problem(field, check[2]);
            }
        }

        // ---- summary: length check ----
        const summary = document.getElementById("resumeSummary");
        if (summary.value.trim().length < 30 || summary.value.trim().length > 600) {
            problem(summary, "Write 30 to 600 characters (two or three sentences).");
        }

        // ---- education: first school required, extra ones only if started ----
        const schools = document.querySelectorAll("#resumeEducationEntries .resume-entry");
        for (let i = 0; i < schools.length; i++) {
            const entry = schools[i];
            const where = "School " + (i + 1) + ": ";
            const school = entry.querySelector('[name="school[]"]');
            const degree = entry.querySelector('[name="degree[]"]');
            const start = entry.querySelector('[name="eduStart[]"]');
            const end = entry.querySelector('[name="eduEnd[]"]');
            const gpa = entry.querySelector('[name="gpa[]"]');

            const started = school.value.trim() !== "" || degree.value.trim() !== "";
            if (i === 0 || started) {
                if (school.value.trim() === "") { problem(school, "Enter the school name.", where); }
                if (degree.value.trim() === "") { problem(degree, "Enter your degree or program.", where); }
                if (start.value === "") { problem(start, "Choose a start month.", where); }
                if (end.value === "") { problem(end, "Choose an end or expected month.", where); }
                // comparison check: "2029-04" is later than "2024-09" when compared as text
                if (start.value !== "" && end.value !== "" && end.value < start.value) {
                    problem(end, "The end date must come after the start date.", where);
                }
            }
            // range check
            if (gpa.value.trim() !== "" && (!isNumeric(gpa.value) || gpa.value < 0 || gpa.value > 4.3)) {
                problem(gpa, "GPA must be a number from 0 to 4.3.", where);
            }
        }

        // ---- experience: optional, but a started job needs company, role and start ----
        const jobs = document.querySelectorAll("#resumeExperienceEntries .resume-entry");
        for (let i = 0; i < jobs.length; i++) {
            const entry = jobs[i];
            const where = "Job " + (i + 1) + ": ";
            const company = entry.querySelector('[name="company[]"]');
            const role = entry.querySelector('[name="role[]"]');
            const start = entry.querySelector('[name="expStart[]"]');
            const end = entry.querySelector('[name="expEnd[]"]');
            const bullets = entry.querySelector('[name="expBullets[]"]');

            const started = company.value.trim() !== "" || role.value.trim() !== "" ||
                            start.value !== "" || end.value !== "" || bullets.value.trim() !== "";
            if (started) {
                if (company.value.trim() === "") { problem(company, "Enter the company.", where); }
                if (role.value.trim() === "") { problem(role, "Enter your role.", where); }
                if (start.value === "") { problem(start, "Choose a start month.", where); }
                if (start.value !== "" && end.value !== "" && end.value < start.value) {
                    problem(end, "The end date must come after the start date.", where);
                }
                if (bullets.value.length > 1500) {
                    problem(bullets, "Keep this under 1500 characters.", where);
                }
            }
        }

        // ---- projects ----
        const projects = document.querySelectorAll("#resumeProjectEntries .resume-entry");
        for (let i = 0; i < projects.length; i++) {
            const entry = projects[i];
            const where = "Project " + (i + 1) + ": ";
            const name = entry.querySelector('[name="projectName[]"]');
            const link = entry.querySelector('[name="projectLink[]"]');
            const description = entry.querySelector('[name="projectDescription[]"]');

            const started = name.value.trim() !== "" || link.value.trim() !== "" || description.value.trim() !== "";
            if (started && name.value.trim() === "") {
                problem(name, "Enter the project name.", where);
            }
            if (link.value.trim() !== "" && !PATTERNS.url.test(link.value.trim())) {
                problem(link, "Use a full web address starting with https://.", where);
            }
            if (description.value.length > 600) {
                problem(description, "Keep this under 600 characters.", where);
            }
        }

        // ---- skills ----
        const skills = document.getElementById("resumeSkills");
        if (skills.value.length > 300) {
            problem(skills, "Keep your skills under 300 characters.");
        }

        // ---- every one-line field: at most 200 characters (the size of the database column) ----
        for (let field of form.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], input[type="url"]')) {
            if (field.value.length > 200 && !field.classList.contains("resume-invalid")) {
                problem(field, "Keep this under 200 characters.");
            }
        }

        // ---- result ----
        if (problems.length > 0) {
            e.preventDefault();          // stop the form from being sent
            showProblems(problems);
        } else {
            submitBtn.disabled = true;   // stops a double submit
        }
    });

    // if the user comes back to this page with the Back button, turn the button on again
    window.addEventListener("pageshow", function () {
        submitBtn.disabled = false;
    });

    // draw the preview once when the page opens
    updatePreview();

    // everything started fine, so hide the "JavaScript is not running" warning
    document.getElementById("resumeJsWarning").style.display = "none";
});
