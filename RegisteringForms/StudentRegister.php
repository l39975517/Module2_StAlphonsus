<?php 
session_start(); //starts the session
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Student Registration</title>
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
                <?php echo ("Welcome, " . $_SESSION['name'] . "<br>"); //displays the name and role of the user through session superglobals?> 
                <?php echo ("Role: " . $_SESSION['role']); ?>
            </div>
        </nav>
        <div class="container"> <!-- Creates Bootstrap container and sets a heading -->
            <h2>Student Registration Form</h2>
            <form method="POST" action="StudentInsert.php"> <!-- Sets the method and action for the form. The action is a separate file -->
                <div class="mb-3">
                    <label for="firstName" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="firstName" name="firstName" required placeholder="Enter student's first name">
                </div> <!-- Creates a label and input field for student details-->
                <div class="mb-3">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="lastName" required placeholder="Enter student's last name">
                </div>
                <div class="mb-3">
                    <label for="DoB" class="form-label">Date of Birth</label>
                    <input type="date" class="form-control" id="DoB" name="dob" required placeholder="Enter student's date of birth">
                </div>
                <div class="mb-3">
                    <label for="PlaceOfBirth" class="form-label">Place of Birth</label>
                    <input type="text" class="form-control" id="PlaceOfBirth" name="placeOfBirth" required placeholder="Enter student's place of birth">
                </div>
                <div class="mb-3">
                    <label for="Gender" class="form-label">Gender</label>
                    <select class="form-select" id="Gender" name="gender" required>
                        <option value="" disabled selected>-- Select Gender --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select> <!-- Creates a dropdown menu for gender selection -->
                </div>
                <div class="mb-3">
                    <label for="Address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="Address" name="address" required placeholder="Enter student's address">
                </div>
                <div class="mb-3">
                    <label for="PostCode" class="form-label">Post Code</label>
                    <input type="text" class="form-control" id="PostCode" name="postcode" required placeholder="Enter student's post code">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="Enter student's email address">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required placeholder="Enter student's phone number">
                </div>
                <div class="mb-3">
                    <label for="MedicalConditions" class="form-label">Medical Conditions (if any)</label>
                    <input type="text" class="form-control" id="MedicalConditions" name="MedicalConditions" required 
                    placeholder="Enter any medical conditions">
                </div>
                <div class="mb-3">
                    <label for="ClassSelect" class="form-label">Select Class</label>
                    <select class="form-select" id="ClassSelect" name="classSelect" required>
                        <option value="" disabled selected>-- Select Class --</option> <!-- Creates another dropdown menu for class selection with a base value being disabled -->
                        <?php
                        $query = "SELECT class_id, year, `set`, subject_name FROM class, subjects WHERE class.subject_id = subjects.subject_id ORDER BY year, `set`"; //SQL query to select class details and order them
                        $result = $conn->query($query);
                            if ($result && $result->num_rows > 0) { // Checks if tge query runs and if there are runs
                                $all_jobs = $result->fetch_all(MYSQLI_ASSOC);
                                foreach ($all_jobs as $row){
                        ?>
                        <option value="<?php echo $row['class_id']; ?>"><?php echo $row['year'] . " " . $row['set'] . " " . $row['subject_name']; ?></option>
                        <?php //loops through each record found by the query and assigns the ID of the class as the value in the database while showing the other details selected earlier
                              //in the query
                                }
                            } else {
                                echo "<option>No classes found</option>";
                            } //If there are no records, this message is displayed
                        ?>
                    </select>
                </div>
                <div class ="mb-3">
                    <label for="parentSelect" class="form-label">Select Parent</label>
                    <select class="form-select" id="parentSelect" name="parentSelect" required>
                        <option value="" disabled selected>-- Select Parent --</option>
                        <?php
                        $query =" SELECT parent_id, parent_first_name, parent_last_name FROM parents ";
                        $result = $conn->query($query);
                        $allresults = $result->fetch_all(MYSQLI_ASSOC);
                            foreach ($allresults as $row){
                        ?>
                        <option value="<?php echo( $row['parent_id'] . " " .$row['parent_first_name'] . " " . $row['parent_last_name']); ?>">
                            <?php echo( $row['parent_id'] . " " .$row['parent_first_name'] . " " . $row['parent_last_name']); ?>
                        </option>
                        <?php
                            } //same as above but for parents.
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
        </div>
    </body>
</html>