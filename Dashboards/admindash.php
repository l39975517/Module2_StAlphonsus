<?php 
session_start(); 
//starts sessions
?>
<html>
    <head>
        <title>Admin Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/Dashboard.css">
    </head>
    <?php include "../database_connect.php"; //creates connection to database?>
    <body>
        <nav class="navbar">
            <div class="container-fluid">
                <a class="navbar-brand" href="../Welcome.html" style = "color: black; font-size: 30px;">
                    <img src="../Images/logo.png" alt="Academy of Knowledge Logo" width="200" height="160">
                    St Alphonsus Primary School
                </a>
                <?php echo ("Welcome, " . $_SESSION['name'] . "<br>"); ?>
                <?php echo ("Role: " . $_SESSION['role']); //outputs the users name and role ?>
            </div>
        </nav>
        <h1>Welcome to the Admin Dashboard</h1> <!-- Plain Text -->
        <p>These buttons take you to review the details of the everyone involved in the school.</p> <!-- Plain Text -->
        <div class = row></div>
            <div class = "dashboard-buttons">
                <a href="../SearchingForms/StudentSearch.php" class="btn">View Student Details</a> <!-- Creates buttons that link to different files -->
                <a href="../SearchingForms/StaffSearch.php" class="btn">View Staff Details</a>
                <a href="../SearchingForms/ParentSearch.php" class="btn">View Parent Details</a>
                <a href="../SearchingForms/ApplicantSearch.php" class="btn">View Applicant Details</a>
            </div>
        </div>  
        <br><br><br>
        <p>These buttons take you to add the details of new students, parents and staff.</p> <!-- Plain Text -->
        <div class = row>
            <div class = "dashboard-buttons">
                <a href="../RegisteringForms/StudentRegister.php" class="btn">Add Student Details</a> <!-- Creates buttons that link to different files -->
                <a href="../RegisteringForms/StaffRegister.php" class="btn">Add Staff Details</a>
                <a href="../RegisteringForms/ParentRegister.php" class="btn">Add Parent Details</a>
                <a href="../RegisteringForms/class_form.php" class="btn">Add Class Details</a>
            </div>
        </div>
        <p>These buttons take you to update the details of  students, parents and staff.</p> <!-- Plain Text -->
        <div class = row>
            <div class = "dashboard-buttons">
                <a href="../UpdateForms/UpdateStudent.php" class="btn">Update Student Details</a> <!-- Creates buttons that link to different files -->
                <a href="../UpdateForms/UpdateStaff.php" class="btn">Update Staff Details</a>
                <a href="../UpdateForms/UpdateParent.php" class="btn">Update Parent Details</a>
            </div>
        </div>
        <p>These buttons take you to delete the details of  students, parents and staff.</p> <!-- Plain Text -->
        <P>Only use these if ABSOLUTELY Necessary, deleting the details PERMANENTLY removes them from the database.</P>  <!-- Plain Text -->
        <div class = row>
            <div class = "dashboard-buttons">
                <a href="../DeleteForms/DeleteStudent.php" class="btn">Delete Student Details</a> <!-- Creates buttons that link to different files -->
                <a href="../DeleteForms/DeleteStaff.php" class="btn">Delete Staff Details</a>
                <a href="../DeleteForms/DeleteParent.php" class="btn">Delete Parent Details</a>
                <a href="../DeleteForms/DeleteApplicant.php" class="btn">Delete Applicant Details</a>
            </div>
        </div>
    </body>
</html>