<?php 
session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Student Search</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/Dashboard.css">
        <?php include "../database_connect.php"; ?>
    </head>
    <!--
    READ ME
    Due to similarity between files, view the comments in ParentSearch.php
    -->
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
            <h2>Student Search Form</h2>
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="student_ID" class="form-label">Student ID</label>
                    <input type="text" class="form-control" id="student_ID" name="student_ID" placeholder="Enter student ID">
                </div>
                <div class="mb-3">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Enter student surname">
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <button type="button" class="btn btn-secondary" onclick="window.location.href=window.location.pathname">Reset</button>
                </div>
            </form>
        </div>
        <div class = "container">
            <table>
                <tr>
                    <th>Student ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Gender</th>
                    <th>Address</th>
                    <th>Postcode</th>
                    <th>Email</th>
                    <th>Medical Conditions</th>
                </tr>
                <tbody>
                <?php
                $query = "SELECT * FROM students"; // base query
                    
                    // Build WHERE clause based on form inputs
                    $conditions = array();
                    if (!empty($_POST['student_ID'])) {
                        $student_ID = mysqli_real_escape_string($conn, $_POST['student_ID']);
                        $conditions[] = "student_id LIKE '%$student_ID%'";
                    }
                    if (!empty($_POST['lastName'])) {
                        $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
                        $conditions[] = "last_name LIKE '%$lastName%'";
                    }
                    
                    // Add WHERE clause if conditions exist
                    if (!empty($conditions)) {
                        $query .= " WHERE " . implode(" AND ", $conditions);
                    }
                    $result = mysqli_query($conn, $query); // execute query
                    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC); // fetch all records as associative array
                    foreach ($rows as $row) { // loop through each record
                        echo "<tr>";
                        echo "<td>" . $row['student_id'] . "</td>";
                        echo "<td>" . $row['first_name'] . "</td>";
                        echo "<td>" . $row['last_name'] . "</td>";
                        echo "<td>" . $row['gender'] . "</td>";
                        echo "<td>" . $row['address'] . "</td>";
                        echo "<td>" . $row['post_code'] . "</td>";
                        echo "<td>" . $row['email'] . "</td>";
                        echo "<td>" . $row['medical'] . "</td>";
                        echo "</tr>";
                    }
                ?>
            </tbody>
            </table>
        </div>
    </body>
</html>