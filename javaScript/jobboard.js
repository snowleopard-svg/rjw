 function openpostform() {
    window.location.href = "../php/create-new-listing.php";
}

document.getElementById("jobForm").addEventListener("submit-job-btn", async (e) => {
    e.preventDefault();

const job = {
        title: document.getElementById("title").value,
        company: document.getElementById("company").value,
        location: document.getElementById("location").value,
        salary: document.getElementById("salary").value,
        link: document.getElementById("reflink").value,
        description: document.getElementById("description").value,
        JobType: document.getElementById("JobType").value
    };

    console.log(job);

    fetch("submit-new-listing.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify(job)
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
    });
});
function filterJobs(){
    const keyword =
        document.getElementById("keyword-search")
        .value.toLowerCase();

    const location =
        document.getElementById("location-filter")
        .value.toLowerCase();

    const jobType =
        document.getElementById("job-type-filter")
        .value.toLowerCase();

    const experience =
        document.getElementById("experience-filter")
        .value.toLowerCase();

    const minSalary =
        document.getElementById("minimum-salary")
        .value;

    const jobs =
        document.querySelectorAll(".job-card");

    jobs.forEach(job => {

        const title =
            job.dataset.title;

        const company =
            job.dataset.company;

        const jobLocation =
            job.dataset.location;

        const type =
            job.dataset.jobtype;

        const exp =
            job.dataset.experience;

        const salary =
            parseInt(job.dataset.salary) || 0;

        let visible = true;

        if(
            keyword &&
            !title.includes(keyword) &&
            !company.includes(keyword)
        )
        {
            visible = false;
        }

        if(
            location &&
            jobLocation !== location
        )
        {
            visible = false;
        }

        if(
            jobType &&
            type !== jobType
        )
        {
            visible = false;
        }

        if(
            experience &&
            exp !== experience
        )
        {
            visible = false;
        }

        if(
            minSalary &&
            salary < parseInt(minSalary)
        )
        {
            visible = false;
        }

        job.style.display =
            visible ? "block" : "none";

    });
}
function clearFilters() {
    document.getElementById("keyword-search").value = "";
    document.getElementById("job-type-filter").value = "";
    document.getElementById("location-filter").value = "";
    document.getElementById("experience-filter").value = "";
    document.getElementById("minimum-salary").value = "";

    document
        .querySelectorAll(".job-card")
        .forEach(job => {
            job.style.display = "block";
        });
}
//add whatever the tracker thingy
function addtotracker(){
    fetch("tracker-action.php", {
        method: "POST",
        headers: {
            "Content-Type":
            "application/x-www-form-urlencoded"
        },
        body: `jobID=${id}`
    })
    .then(() => {
        alert("Job added to tracker!");
    });
}

function closeform(){
    window.location.href = "../php/jobboard.php";
}
function approveJob(id) {
    sendAction(id, "approve");
}

function rejectJob(id) {
    sendAction(id, "reject");
}

function deleteJob(id) {
    if(confirm("Delete this listing?")) {
        sendAction(id, "delete");
    }
}
function editJob(id){
    window.location.href = "edit-job.php?id=" + id;
}

function sendAction(id, action) {
    fetch("../php/admin-actions.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `id=${id}&action=${action}`
    })
    .then(() => location.reload());
}