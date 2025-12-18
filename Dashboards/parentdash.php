<?php
session_start();
?>
<html>
<head>
    <meta charset="UTF-8">
    <title>Parent Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <link rel ="stylesheet" href="../CSS/Dashboard.css">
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
    <h1>Parent Dashboard</h1>


<?php
include "../database_connect.php";

// Ensure parent is logged in (accept either login_id or parent_id)

$parentid = (int) $_SESSION['login_id'];
// Determine parent's identity (prefer explicit parent_id if set)
if (isset($parentid)) {
    $sql = "SELECT students.student_id, students.first_name, students.last_name, students.email FROM students
        INNER JOIN parent_student ON students.student_id = parent_student.student_id
        INNER JOIN parents ON parent_student.parent_id = parents.parent_id
        WHERE parents.parent_id = '$parentid'"; //gets student details from table links
} 
else {
    $sql = "SELECT students.student_id, students.first_name, students.last_name, students.email FROM students
        INNER JOIN parent_student ON students.student_id = parent_student.student_id
        INNER JOIN parents ON parent_student.parent_id = parents.parent_id
        WHERE parents.parent_id = '$parentid'";
}

$result = $conn->query($sql); //runs query

if ($result && $result->num_rows > 0) { //for however many results are returned, output them in a table
    echo "<h2>Your Children</h2>";
    echo "<table class='table'><thead><tr><th>First Name</th><th>Last Name</th><th>Email</th></tr></thead><tbody>";
    while ($row = $result->fetch_assoc()) {
        $fn = htmlspecialchars($row['first_name']); //sanitizing output to provide extra security AND assigning variables
        $ln = htmlspecialchars($row['last_name']);
        $email = htmlspecialchars($row['email']);
        echo "<tr><td>$fn</td><td>$ln</td><td>$email</td></tr>"; //outputs the data in rows
    }
    echo "</tbody></table>";
} else {
    echo "<p>You have no children linked to your account.</p>"; //error message if no children are found
}
?>