 function openpostform() {
    document.getElementById("popup").style.display = "flex";
    document.getElementById("tracker-container").style.backgroundColor = "transparent";
}

function closepopup() {
    document.getElementById("popup").style.display = "none";
}

document.getElementById("jobForm").addEventListener("submit-job-btn", async (e) => {
    e.preventDefault();

    const formData = new FormData(document.getElementById("jobForm"));

    const response = await fetch("submit-new-listing.php", {
        method: "POST",
        body: formData
    });

    const result = await response.text();
    console.log(result);

});
function clearFilters() {
    window.location.href = "jobboard.php";
}
//add whatever the tracker thingy
function addtotracker(){
    alert("added to tracker");
}