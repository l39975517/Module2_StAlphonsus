<?php 
session_start(); //Starts sessions
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Student Update</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/Dashboard.css">
    </head>
    <?php include "../database_connect.php"; ?>
    <body>
        <nav class="navbar">
            <div class="container-fluid">
                <a class="navbar-brand" href="../Welcome.html" style="color: black; font-size: 30px;">
                    <img src="../Images/logo.png" alt="Academy of Knowledge Logo" width="200" height="160">
                    St Alphonsus Primary School
                </a>
                <?php echo ("Welcome, " . $_SESSION['name'] . "<br>"); //displays user name and role through sessions superglobals?>
                <?php echo ("Role: " . $_SESSION['role']); ?>
            </div>
        </nav>
        <div class="container">
            <h2>Student Update Form</h2>
            <form method="POST" action="StudentUpdate.php"><!-- Creates form that links to StudentUpdate.php -->
                <div class ="mb-3">
                    <label for="studentSelect" class="form-label">Select Student</label>
                    <select class="form-select" id="studentSelect" name="studentSelect" required>
                        <option value="" disabled selected>-- Select Student --</option>
                        <?php
                        $query =" SELECT student_id, first_name, last_name FROM students ";
                        $result = $conn->query($query);
                        $allresults = $result->fetch_all(MYSQLI_ASSOC);
                            foreach ($allresults as $row){ // For each student in the database, populate the dropdown with their ID, first name and last name
                        ?>
                        <option value="<?php echo( $row['student_id'] . " " .$row['first_name'] . " " . $row['last_name']); ?>">
                            <?php echo( $row['student_id'] . " " .$row['first_name'] . " " . $row['last_name']); ?>
                        </option>
                        <?php
                            }
                        ?>
                    </select>
                </div>
                <div class="mb-3"> <!-- Update form-->
                    <label for="firstName" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="firstName" name="firstName" placeholder="Enter new first name">
                </div>
                <div class="mb-3">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Enter new last name">
                </div> 
                <div class="mb-3">
                    <label for="Address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="Address" name="address" placeholder="Enter new address">
                </div>
                <div class="mb-3">
                    <label for="PostCode" class="form-label">Post Code</label>
                    <input type="text" class="form-control" id="PostCode" name="postcode" placeholder="Enter new post code">
                </div>
                <div class="mb-3">
                    <label for="medical" class="form-label">Medical Conditions</label>
                    <input type="text" class="form-control" id="medical" name="medical" placeholder="Enter medical conditions">
                </div>
                <div class="mb-3">
                    <label for="ClassSelect" class="form-label">Select Class</label>
                    <select class="form-select" id="ClassSelect" name="classSelect">
                        <option value="" disabled selected>-- Select Class --</option>
                        <?php //same as student, but this time it access the classes table to populate the dropdown
                        $query = "SELECT class_id, year, `set`, subject_name FROM class, subjects WHERE class.subject_id = subjects.subject_id ORDER BY year, `set`";
                        $result = $conn->query($query);
                            if ($result && $result->num_rows > 0) {
                                $all_jobs = $result->fetch_all(MYSQLI_ASSOC);
                                foreach ($all_jobs as $row){
                        ?>
                        <option value="<?php echo $row['class_id']; ?>"><?php echo $row['year'] . " " . $row['set'] . " " . $row['subject_name']; ?></option>
                        <?php
                                }
                            } else {
                                echo "<option>No classes found</option>";
                            }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Student</button>
            </form>   
        </div>
    </body>
</html>