<?php 
session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Staff Registration</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/Dashboard.css">
        <?php include "../database_connect.php"; ?>
    </head>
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
        <!-- 
        READ ME
        This is the Staff Registration Form.
        For the comments of this form, please refer to StudentRegister.php
        -->
        <div class="container">
            <h2>Staff Registration Form</h2>
            <form method="POST" action="StaffInsert.php">
                <div class="mb-3">
                    <label for="firstName" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="firstName" name="firstName" required placeholder="Enter new employee's first name">
                </div>
                <div class="mb-3">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="lastName" required placeholder="Enter new employee's last name">
                </div>
                <div class="mb-3">
                    <label for="BirthDate" class="form-label">Birth Date</label>
                    <input type="date" class="form-control" id="BirthDate" name="BirthDate" required placeholder="Enter new employee's birth date">
                </div>
                <div class="mb-3">
                    <label for="PlaceOfBirth" class="form-label">Place of Birth</label>
                    <input type="text" class="form-control" id="PlaceOfBirth" name="PlaceOfBirth" required placeholder="Enter new employee's place of birth">
                </div>
                <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select class="form-select" id="gender" name="gender" required>
                        <option value="" disabled selected>-- Select Gender --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="Address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="Address" name="Address" required placeholder="Enter new employee's address">
                </div>
                <div class="mb-3">
                    <label for="PostCode" class="form-label">Post Code</label>
                    <input type="text" class="form-control" id="PostCode" name="PostCode" required placeholder="Enter new employee's post code">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="Enter new employee's email address">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required placeholder="Enter new employee's phone number">
                </div>
                <div class="mb-3">
                    <label for="MedicalConditions" class="form-label">Medical Conditions</label>
                    <input type="text" class="form-control" id="MedicalConditions" name="MedicalConditions" required placeholder="Enter new employee's medical conditions">
                </div>
                <div class="mb-3">
                    <label for="schoolEmail" class="form-label">School Email</label>
                    <input type="email" class="form-control" id="schoolEmail" name="schoolEmail" required placeholder="Enter new employee's school email">
                </div>
                <div class="mb-3">
                    <label for="JobType" class="form-label">Job Type</label>
                    <select class="form-select" id="JobType" name="JobType" required>
                        <option value="" disabled selected>-- Select Job Type --</option>
                        <option value="Teacher">Teacher</option>
                        <option value="Administrator">Administrator</option>
                        <option value="Support Staff">Support Staff</option>
                        <option value="Maintenance">Maintenance</option>
                        <option value="HeadTeacher">Head Teacher</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
        </div>
    </body>
</html>