<?php 
session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Applicant Search</title>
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
            <h2>Applicant Search Form</h2>
            <form method="POST" action="">
                <div class ="mb-3">
                    <label for="applicant_id" class="form-label">Applicant ID</label>
                    <input type="text" class="form-control" id="applicant_id" name="applicant_id" placeholder="Enter applicant ID">
                </div>    
                <div class="mb-3">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="lastName" placeholder="Enter last name">
                </div>
                <button type="submit" class="btn btn-primary">Search</button>
                <button type="button" class="btn btn-secondary" onclick="window.location.href=window.location.pathname">Reset</button>
            </form>
        </div>
                <div class = "container">
            <table>
                <tr>
                    <th>Applicant ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Birth Date</th>
                    <th>Address</th>
                    <th>Postcode</th>
                    <th>Medical Conditions</th>
                </tr>
                <tbody>
                <?php
                    $query = "SELECT * FROM applicant"; // base query
                    
                    // create array and add conditions based on form inputs
                    $conditions = array();
                    if (!empty($_POST['lastName'])) {
                        $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
                        $conditions[] = "last_name LIKE '%$lastName%'";
                    }
                    if (!empty($_POST['applicant_id'])) {
                        $applicant_id = mysqli_real_escape_string($conn, $_POST['applicant_id']);
                        $conditions[] = "applicant_id LIKE '%$applicant_id%'";
                    }
                    // join conditions with AND operator
                    if (!empty($conditions)) {
                        $query .= " WHERE " . implode(" AND ", $conditions);
                    }
                    
                    try {
                        $result = mysqli_query($conn, $query); // execute query
                    } catch (mysqli_sql_exception $e) {
                        // show a friendly error message in the table instead of crashing
                        echo "<tr><td colspan='7' style='color: red;'>Database query failed: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                        $result = false;
                    }
                    if ($result) {
                        $rows = mysqli_fetch_all($result, MYSQLI_ASSOC); // fetch all records as associative array
                        foreach ($rows as $row) { // loop through each record
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($row['applicant_id']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['first_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['last_name']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['birth_date']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['address']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['post_code']) . "</td>";
                            echo "<td>" . htmlspecialchars($row['medical']) . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        // No results or query failed (error already displayed above if it failed)
                        echo "<tr><td colspan='7'>No applicants found.</td></tr>";
                    }
                ?>
            </tbody>
            </table>
        </div>
    </body>
</html>