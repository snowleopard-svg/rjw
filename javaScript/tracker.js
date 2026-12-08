// ===== get the elements we need =====
const modal = document.getElementById("app-modal");
const modalTitle = document.getElementById("modal-title");
const openBtn = document.getElementById("open-form-btn");
const closeBtn = document.getElementById("close-form-btn");
const cancelBtn = document.getElementById("app-cancel-btn");
const saveBtn = document.getElementById("app-save-btn");
const form = document.getElementById("tracker-form");
const board = document.getElementById("tracker-board");
const searchInput = document.getElementById("tracker-search");
const filterSelect = document.getElementById("tracker-filter-status");

// the columns, in order from left to right
const statuses = ["saved", "applied", "interview", "offer", "rejected"];

// null = adding a new application, a number = editing that application
let editingId = null;

// the PHP file that loads and saves applications
const serverFile = "../php/tracker.php";

// shown the first time, before anything is saved
const sampleApplications = [
    {
        id: 1,
        company: "Sample Company",
        role: "Junior Web Developer",
        location: "Toronto, ON",
        date: "2026-11-05",
        status: "applied",
        link: "",
        notes: "Follow up next week."
    },
    {
        id: 2,
        company: "Another Company",
        role: "IT Support Intern",
        location: "Remote",
        date: "2026-10-28",
        status: "interview",
        link: "",
        notes: "Interview on Nov 12."
    }
];

let applications = [];
let isGuestPreview = false;

// ===== load and save using PHP =====
// ===== load and save using PHP =====
function loadApplications() {
    fetch(serverFile, { credentials: "same-origin" })
        .then(function (response) {
            if (response.status === 401) {
                isGuestPreview = true;
                applications = sampleApplications.map(function (item) {
                    return Object.assign({}, item);
                });
                renderBoard();
                return null;
            }
            if (!response.ok) {
                throw new Error("Load failed with status " + response.status);
            }
            return response.json();
        })
        .then(function (data) {
            if (data === null) {
                return;
            }
            isGuestPreview = false;
            applications = Array.isArray(data) ? data : [];
            renderBoard();
        })
        .catch(function (error) {
            console.log("Could not load applications:", error);
            isGuestPreview = false;
            applications = [];
            renderBoard();
        });
}

function saveApplications() {
    fetch(serverFile, {
        method: "POST",
        credentials: "same-origin",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(applications)
    })
        .then(function (response) {
            if (response.status === 401) {
                alert("Please log in to save your tracker changes to your account.");
                loadApplications();
                return null;
            }
            if (!response.ok) {
                throw new Error("Save failed with status " + response.status);
            }
            return response.text();
        })
        .catch(function (error) {
            console.log("Could not save applications:", error);
        });
}

// ===== helper functions =====
function formatDate(dateText) {
    if (dateText === "") {
        return "";
    }
    const date = new Date(dateText + "T00:00");
    return date.toLocaleDateString("en-CA", { month: "short", day: "numeric", year: "numeric" });
}

function countStatus(status) {
    return applications.filter(function (app) {
        return app.status === status;
    }).length;
}


// ===== draw all the cards on the board =====
function renderBoard() {
    // empty every column first
    const lists = document.querySelectorAll(".kanban-list");
    lists.forEach(function (list) {
        list.innerHTML = "";
    });

    // what the user typed and picked
    const searchText = searchInput.value.trim().toLowerCase();
    const filterStatus = filterSelect.value;

    // add a card for each application
    applications.forEach(function (app) {
        // skip it if it doesn't match the search
        const matchesSearch = app.company.toLowerCase().includes(searchText) ||
                              app.role.toLowerCase().includes(searchText);

        // skip it if it doesn't match the filter
        const matchesFilter = filterStatus === "all" || app.status === filterStatus;

        if (!matchesSearch || !matchesFilter) {
            return;
        }

        const list = document.querySelector('.kanban-column[data-status="' + app.status + '"] .kanban-list');

        let meta = app.location;
        if (app.date !== "") {
            if (meta !== "") {
                meta += " · ";
            }
            meta += "Applied " + formatDate(app.date);
        }

        const card = document.createElement("li");
        card.className = "app-card";
        card.dataset.id = app.id;
        card.innerHTML = `
            <article>
                <h4 class="app-card-company">${app.company}</h4>
                <p class="app-card-role">${app.role}</p>
                <p class="app-card-meta">${meta}</p>
                <p class="app-card-notes">${app.notes}</p>
                <div class="app-card-actions">
                    <button type="button" class="move-left" aria-label="Move left">&larr;</button>
                    <button type="button" class="app-card-edit">Edit</button>
                    <button type="button" class="app-card-delete">Delete</button>
                    <button type="button" class="move-right" aria-label="Move right">&rarr;</button>
                </div>
            </article>
        `;

        list.appendChild(card);
    });

    updateCounts();
}


// ===== update the numbers =====
function updateCounts() {
    // the number next to each column heading
    statuses.forEach(function (status) {
        const countSpan = document.querySelector('.kanban-column[data-status="' + status + '"] .column-count');
        countSpan.textContent = countStatus(status);
    });

    // the three boxes at the top
    document.getElementById("tracker-total").textContent = applications.length;
    document.getElementById("stat-interview").textContent = countStatus("interview");
    document.getElementById("stat-offer").textContent = countStatus("offer");
}


// ===== open and close the pop-up =====
function openModal() {
    editingId = null;
    modalTitle.textContent = "Add an Application";
    saveBtn.textContent = "Save Application";
    modal.classList.add("show");
}

function openEditModal(app) {
    editingId = app.id;
    modalTitle.textContent = "Edit Application";
    saveBtn.textContent = "Save Changes";

    // fill the form with this application's info
    document.getElementById("app-company").value = app.company;
    document.getElementById("app-role").value = app.role;
    document.getElementById("app-location").value = app.location;
    document.getElementById("app-date").value = app.date;
    document.getElementById("app-status").value = app.status;
    document.getElementById("app-link").value = app.link;
    document.getElementById("app-notes").value = app.notes;

    modal.classList.add("show");
}

function closeModal() {
    modal.classList.remove("show");
    form.reset(); // clear anything typed in the form
    editingId = null;
}

openBtn.addEventListener("click", openModal);
closeBtn.addEventListener("click", closeModal);
cancelBtn.addEventListener("click", closeModal);

// close the pop-up if you click the dark area outside the box
modal.addEventListener("click", function (event) {
    if (event.target === modal) {
        closeModal();
    }
});


// ===== save (add a new one or update an existing one) =====
form.addEventListener("submit", function (event) {
    event.preventDefault(); // stop the page from reloading

    const company = document.getElementById("app-company").value.trim();
    const role = document.getElementById("app-role").value.trim();
    const location = document.getElementById("app-location").value.trim();
    const date = document.getElementById("app-date").value;
    const status = document.getElementById("app-status").value;
    const link = document.getElementById("app-link").value.trim();
    const notes = document.getElementById("app-notes").value.trim();

    if (editingId === null) {
        // adding a new application
        applications.push({
            id: Date.now(), // a unique number for each application
            company: company,
            role: role,
            location: location,
            date: date,
            status: status,
            link: link,
            notes: notes
        });
    } else {
        // updating the one being edited
        const app = applications.find(function (a) {
            return a.id === editingId;
        });
        app.company = company;
        app.role = role;
        app.location = location;
        app.date = date;
        app.status = status;
        app.link = link;
        app.notes = notes;
    }

    saveApplications();
    renderBoard();
    closeModal();
});


// ===== move a card left or right =====
function moveCard(app, direction) {
    const currentIndex = statuses.indexOf(app.status);
    const newIndex = currentIndex + direction;

    // only move if there is a column in that direction
    if (newIndex >= 0 && newIndex < statuses.length) {
        app.status = statuses[newIndex];
    }
}


// ===== buttons on the cards (edit, delete, move) =====
board.addEventListener("click", function (event) {
    const card = event.target.closest(".app-card");
    if (card === null) {
        return; // the click wasn't on a card
    }

    const id = Number(card.dataset.id);
    const app = applications.find(function (a) {
        return a.id === id;
    });

    if (event.target.classList.contains("app-card-edit")) {
        openEditModal(app);
        return; // nothing to save yet, that happens when the form is submitted
    }

    if (event.target.classList.contains("app-card-delete")) {
        if (confirm("Delete the application for " + app.company + "?")) {
            applications = applications.filter(function (a) {
                return a.id !== id;
            });
        }
    } else if (event.target.classList.contains("move-left")) {
        moveCard(app, -1);
    } else if (event.target.classList.contains("move-right")) {
        moveCard(app, 1);
    } else {
        return; // clicked somewhere else on the card
    }

    saveApplications();
    renderBoard();
});


// ===== search and filter =====
searchInput.addEventListener("input", renderBoard);
filterSelect.addEventListener("change", renderBoard);


// load the applications from the server when the page opens
loadApplications();