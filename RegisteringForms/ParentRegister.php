<?php 
session_start();
?><html>
    <head>
        <meta charset="UTF-8">
        <title>Parent Registration</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/Dashboard.css">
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
        This is the Parent Registration Form.
        For the comments of this form, please refer to StudentRegister.php
        -->
        <div class="container">
            <h2>Parent Registration Form</h2>
            <form method="POST" action="ParentInsert.php">
                <div class="mb-3">
                    <label for="firstName" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="firstName" name="firstName" required placeholder="Enter the first name">
                </div>
                <div class="mb-3">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="lastName" required placeholder="Enter the last name">
                </div>
                <div class="mb-3">
                    <label for="BirthDate" class="form-label">Birth Date</label>
                    <input type="date" class="form-control" id="BirthDate" name="dob" required placeholder="Enter the birth date">
                </div>
                <div class="mb-3">
                    <label for="Address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="Address" name="address" required placeholder="Enter the address">
                </div>
                <div class="mb-3">
                    <label for="PostCode" class="form-label">Post Code</label>
                    <input type="text" class="form-control" id="PostCode" name="postcode" required placeholder="Enter the post code">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="email" name="email" required placeholder="Enter the email address">
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required placeholder="Enter the phone number">
                </div>
                <div class="mb-3">
                    <label for="Occupation" class="form-label">Occupation</label>
                    <input type="text" class="form-control" id="Occupation" name="occupation" required placeholder="Enter the occupation">
                </div>
                <button type="submit" class="btn btn-primary">Register</button>
            </form>
        </div>
    </body>
</html>