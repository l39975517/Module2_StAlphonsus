<?php 
session_start();
//READ ME
//due to similiarities in the files, please view UpdateStudent.php for comments
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Parent Update</title>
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
            <h2>Parent Update Form</h2>
            <form method="POST" action="ParentUpdate.php">
                <div class ="mb-3">
                    <label for="ParentSelect" class="form-label">Select Parent</label>
                    <select class="form-select" id="ParentSelect" name="ParentSelect" required>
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
                    <label for="phone" class="form-label">Phone Number</label>
                    <input type="text" class="form-control" id="phone" name="phone" placeholder="Enter new phone number">
                </div>
                <div class="mb-3">
                    <label for="Occupation" class="form-label">Occupation</label>
                    <input type="text" class="form-control" id="Occupation" name="Occupation" placeholder="Enter occupation">
                </div>
                <button type="submit" class="btn btn-primary">Update Parent</button>
            </form>   
        </div>
    </body>
</html>