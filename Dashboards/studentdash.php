<?php
session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Student Dashboard</title>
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
        <h1>Student Dashboard</h1>
    </body>
</html>
<?php
include "../database_connect.php";

$studentid = (int) $_SESSION['login_id']; //assigns session variable to a local variable
// Determine student's identity (prefer explicit student_id if set)
if (isset($studentid)) {
    $sql = "SELECT students.student_id, students.first_name, students.last_name, students.email, class.year, class.set, subjects.subject_name FROM students, class, subjects
        WHERE students.student_id = '$studentid' AND students.class_id = class.class_id AND class.subject_id = subjects.subject_id";
} 

$result = $conn->query($sql); //runs query

if ($result && $result->num_rows > 0) { //for however many results are returned, output them in a table
    echo "<h2>Your Details</h2>";
    echo "<table class='table'><thead><tr><th>First Name</th><th>Last Name</th><th>Email</th><th>Year</th><th>Set</th><th>Subject</th></tr></thead><tbody>"; //table headers
    while ($row = $result->fetch_assoc()) {
        $fn = htmlspecialchars($row['first_name']); //sanitizing output to provide extra security AND assigning variables
        $ln = htmlspecialchars($row['last_name']);
        $email = htmlspecialchars($row['email']);
        $classyear = htmlspecialchars($row['year']);
        $classset = htmlspecialchars($row['set']);
        $subject = htmlspecialchars($row['subject_name']);
        echo "<tr><td>$fn</td><td>$ln</td><td>$email</td><td>$classyear</td><td>$classset</td><td>$subject</td></tr>";//outputs the data in rows
    }
    echo "</tbody></table>";
} else {
    echo "<p>You have no children linked to your account.</p>";
}
?>
