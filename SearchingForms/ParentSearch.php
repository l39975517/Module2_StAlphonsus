<?php 
session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Parent Search</title>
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
        <div class="container">
            <h2>Parent Search Form</h2>
            <form method="POST" action="">    <!-- Creates a form to search for parents based on their surname --> 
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
                <tr> <!-- Creates a table with the headers of the parents information-->
                    <th>Parent ID</th>
                    <th>First Name</th>
                    <th>Last Name</th>
                    <th>Birth Date</th>
                    <th>Address</th>
                    <th>Postcode</th>
                    <th>Email</th>
                    <th>Phone Number</th>
                    <th>Occupation</th>
                </tr>
                <tbody>
                <?php
                    $query = "SELECT * FROM parents"; // base query
                    
                    // create array and add conditions based on form inputs
                    $conditions = array();
                    if (!empty($_POST['lastName'])) {
                        $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
                        $conditions[] = "parent_last_name LIKE '%$lastName%'";
                    }
                    
                    // join conditions with AND operator
                    if (!empty($conditions)) {
                        $query .= " WHERE " . implode(" AND ", $conditions);
                    }
                    
                    $result = mysqli_query($conn, $query); // execute query
                    $rows = mysqli_fetch_all($result, MYSQLI_ASSOC); // fetch all records as associative array
                    foreach ($rows as $row) { // loop through each record and display the values in the table
                        echo "<tr>";
                        echo "<td>" . $row['parent_id'] . "</td>";
                        echo "<td>" . $row['parent_first_name'] . "</td>";
                        echo "<td>" . $row['parent_last_name'] . "</td>";
                        echo "<td>" . $row['birth_date'] . "</td>";
                        echo "<td>" . $row['address'] . "</td>";
                        echo "<td>" . $row['Postcode'] . "</td>";
                        echo "<td>" . $row['Email'] . "</td>";
                        echo "<td>" . $row['phone_number'] . "</td>";
                        echo "<td>" . $row['Occupation'] . "</td>";
                        echo "</tr>";
                    }
                ?>
            </tbody>
            </table>
        </div>
    </body>
</html>