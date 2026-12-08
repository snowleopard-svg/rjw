<!DOCTYPE html>
<html>
<head>
    <title>moo3</title>
    <link rel="stylesheet" href="../css/whateverstyle.css">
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

$result = $conn->query("
    SELECT *
    FROM joblistings
    ORDER BY
        CASE
            WHEN Status='Pending' THEN 1
            WHEN Status='Approved' THEN 2
            WHEN Status='Rejected' THEN 3
        END
");

?>

<h1>Admin Dashboard</h1>

<div class="admin-container">

<?php while($job = $result->fetch_assoc()) { ?>

    <div class="admin-card">

        <h2><?php echo $job['JobTitle']; ?></h2>

        <p>
            <strong>Company:</strong>
            <?php echo $job['Company']; ?>
        </p>

        <p>
            <strong>Location:</strong>
            <?php echo $job['Location']; ?>
        </p>

        <p>
            <strong>Salary:</strong>
            <?php echo $job['Salary']; ?>
        </p>

        <p>
            <strong>Type:</strong>
            <?php echo $job['JobType']; ?>
        </p>

        <p>
            <strong>Status:</strong>
            <?php echo $job['Status']; ?>
        </p>

        <p>
            <?php echo $job['Description']; ?>
        </p>

        <div class="admin-actions">

            <?php if($job['Status'] == 'Pending') { ?>

                <button class="approve-btn" onclick="approveJob(<?php echo $job['ID']; ?>)">
                    Approve
                </button>

                <button class="reject-btn" onclick="rejectJob(<?php echo $job['ID']; ?>)">
                    Reject
                </button>

            <?php } ?>

                <button class="edit-btn" onclick="editJob(<?php echo $job['ID']; ?>)">
                    Edit
                </button>
                <button class="delete-btn" onclick="deleteJob(<?php echo $job['ID']; ?>)">
                    Delete
                </button>
        </div>

    </div>

<?php } ?>

</div>

</div>


</body>
</html>
