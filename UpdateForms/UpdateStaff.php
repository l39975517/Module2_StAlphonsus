<?php 
session_start();
//READ ME
//Due to similarities in the files, please view UpdateStudent.php for comments
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Staff Update</title>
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
                <?php echo ("Welcome, " . $_SESSION['name'] . "<br>"); ?>
                <?php echo ("Role: " . $_SESSION['role']); ?>
            </div>
        </nav>
        <div class="container">
            <h2>Staff Update Form</h2>
            <form method="POST" action="StaffUpdate.php">
                <div class ="mb-3">
                    <label for="StaffSelect" class="form-label">Select Staff Member</label>
                    <select class="form-select" id="StaffSelect" name="StaffSelect" required>
                        <option value="" disabled selected>-- Select Staff Member --</option>
                        <?php
                        $query =" SELECT teacher_id, first_name, last_name FROM teachers ";
                        $result = $conn->query($query);
                        $allresults = $result->fetch_all(MYSQLI_ASSOC);
                            foreach ($allresults as $row){
                        ?>
                        <option value="<?php echo( $row['teacher_id'] . " " .$row['first_name'] . " " . $row['last_name']); ?>">
                            <?php echo( $row['teacher_id'] . " " .$row['first_name'] . " " . $row['last_name']); ?>
                        </option>
                        <?php
                            }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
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
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Enter new email address">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter new phone number">
                </div>
                <div class="mb-3">
                    <label for="medical" class="form-label">Medical Conditions</label>
                    <input type="text" class="form-control" id="medical" name="medical" placeholder="Enter medical conditions">
                </div>
                <div class="mb-3">
                    <label for="school_email" class="form-label">School Email</label>
                    <input type="text" class="form-control" id="school_email" name="school_email" placeholder="Enter new school email">
                </div>
                <div class="mb-3">
                    <label for ="JobSelect" class="form-label">Select Job Type</label>
                    <select class="form-select" id="JobType" name="JobSelect" required>
                        <option value="" disabled selected>-- Select Job Type --</option>
                        <option value="Teacher">Teacher</option>
                        <option value="Administrator">Administrator</option>
                        <option value="Support Staff">Support Staff</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="HeadTeacher">Head Teacher</option>
                    </select>
                <button type="submit" class="btn btn-primary">Update Staff</button>
            </form>   
        </div>
    </body>
</html>