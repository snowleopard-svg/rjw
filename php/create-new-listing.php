<!DOCTYPE html>
<html>
<head>
<title>moo2</title>

<link rel="stylesheet" href="../css/whateverstyle.css">
    
    <!--add the nav bar here-->
    
</head>
<body>
<script src="../javaScript/jobboard.js"></script>

    <div class="page-container">
        <div class="form-card">

        <button id="closeBtn" type="button" onclick="closeform()">Go Back</button>

        <h2 id="postajob" >Post a New Job</h2>

        <form id="jobForm" method="POST" action="submit-new-listing.php">

            <div class="form-group">
                <label for="title">Job Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    placeholder="e.g. Software Developer"
                    required>
            </div>

            <div class="form-group">
                <label for="company">Company</label>
                <input
                    type="text"
                    id="company"
                    name="company"
                    placeholder="e.g. Microsoft"
                    required>
            </div>

            <div class="form-row">

                <div class="form-group">
                    <label for="location">Location</label>
                    <select id="location" name="location" required>
                        <option value="">Select Location</option>
                        <option value="remote">Remote</option>
                        <option value="toronto">Toronto</option>
                        <option value="vancouver">Vancouver</option>
                        <option value="montreal">Montreal</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="JobType">Job Type</label>
                    <select id="JobType" name="JobType" required>
                        <option value="">Select Type</option>
                        <option value="full-time">Full Time</option>
                        <option value="part-time">Part Time</option>
                        <option value="contract">Contract</option>
                        <option value="internship">Internship</option>
                    </select>
                </div>

            </div>

            <div class="form-group">
                <label for="salary">Salary</label>
                <input
                    type="text"
                    id="salary"
                    name="salary"
                    placeholder="$60,000 - $80,000">
            </div>

            <div class="form-group">
                <label for="reflink">Reference Link</label>
                <input
                    type="url"
                    id="reflink"
                    name="reflink"
                    placeholder="https://example.com/job-posting">
            </div>

            <div class="form-group">
                <label for="description">Job Description</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Describe the position, requirements, and responsibilities..."
                    rows="6"></textarea>
            </div>

            <button id="submit-job-btn" type="submit">
                Post Job
            </button>

        </form>

    </div>

</div>



</body>

</html>


