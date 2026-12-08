<!DOCTYPE html>
<html>
<head>
    <title>moo4</title>
    <link rel="stylesheet" href="whateverstyle.css">
</head>

<body>
<script src="../javaScript/jobboard.js"></script>

<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "joblistings"
);

$id = $_GET['id'];

$stmt = $conn->prepare(
    "SELECT * FROM joblistings WHERE ID=?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$job = $result->fetch_assoc();

?>

<form action="update-job.php" method="POST">

    <input
        type="hidden"
        name="id"
        value="<?php echo $job['ID']; ?>">

    <label>Job Title</label>
    <input
        type="text"
        name="title"
        value="<?php echo $job['JobTitle']; ?>">

    <label>Company</label>
    <input
        type="text"
        name="company"
        value="<?php echo $job['Company']; ?>">

    <label>Location</label>
    <input
        type="text"
        name="location"
        value="<?php echo $job['Location']; ?>">

    <label>Salary</label>
    <input
        type="text"
        name="salary"
        value="<?php echo $job['Salary']; ?>">

    <label>Reference Link</label>
    <input
        type="text"
        name="reflink"
        value="<?php echo $job['Reference_link']; ?>">

    <label>Job Type</label>
    <input
        type="text"
        name="JobType"
        value="<?php echo $job['JobType']; ?>">

    <label>Status</label>
    <select name="Status">
        <option value="Pending"
            <?php if($job['Status']=="Pending") echo "selected"; ?>>
            Pending
        </option>

        <option value="Approved"
            <?php if($job['Status']=="Approved") echo "selected"; ?>>
            Approved
        </option>

        <option value="Rejected"
            <?php if($job['Status']=="Rejected") echo "selected"; ?>>
            Rejected
        </option>
    </select>

    <label>Description</label>
    <textarea
        name="description"><?php echo $job['Description']; ?></textarea>

    <button type="submit">
        Save Changes
    </button>

</form>

</div>

</div>


</body>
</html>
