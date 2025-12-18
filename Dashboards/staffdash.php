<?php 
session_start();
//READ ME
//due to the similiarties between the admin and staff dashboard files 
// the comments have been kept to a minimum and only appear in the admin dashboard file
?>
<html>
    <head>
        <title>Staff Dashboard</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/Dashboard.css">
    </head>
    <body>
        <nav class="navbar">
            <div class="container-fluid">
                <a class="navbar-brand" href="../Welcome.html" style = "color: black; font-size: 30px;">
                    <img src="../Images/logo.png" alt="Academy of Knowledge Logo" width="200" height="160">
                    St Alphonsus Primary School
                </a>
                <?php echo ("Welcome, " . $_SESSION['name'] . "<br>"); ?>
                <?php echo ("Role: " . $_SESSION['role']); ?>
            </div>
        </nav>
        <h1>Welcome to the Staff Dashboard</h1>
        <p>These buttons take you to review the details of the students, parents and classes in the school.</p>
        <p>Only ever view parent details if an incident has occurred on premises and you are the resolving authority.</p>
        <div class = row></div>
            <div class = "dashboard-buttons">
                <a href="../SearchingForms/StudentSearch.php" class="btn">View Student Details</a>
                <a href="../SearchingForms/ParentSearch.php" class="btn">View Parent Details</a>
            </div>
        </div>  
        <br><br><br>
    </body>
</html>