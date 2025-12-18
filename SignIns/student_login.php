<?php
session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Student Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel ="stylesheet" href="../CSS/Signin.css">
    </head>
    <h1>Login Form</h1>
    <form method="POST">
        <label for="email">Email:</label>
        <input type="text" id="email" name="email" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
</html>
<?php
include "../database_connect.php";
$query = "SELECT * FROM login"; // SQL query to fetch all records
$result = $conn ->query($query); // execute query
$all_users = $result->fetch_all(MYSQLI_ASSOC); // fetch all records as associative array
?>
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(empty($_POST['email']) || empty($_POST['password'])) { //if the email or password fields are empty, show error message
        echo "Both fields are required.";
    } 
    else {
        $email = $_POST['email'];
        $password = $_POST['password']; //assign variables to the inputted email and password
        $temp = false;
        foreach ($all_users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) { //check if the email and password match any records in the database
                $temp = true;
                switch ($user['role']) {
                case 'Student':
                    $query = "SELECT first_name, last_name FROM students, login WHERE login.login_id = students.login_id";
                    $result = $conn ->query($query); // execute query
                    $name = $result->fetch_assoc();
                    $_SESSION['name'] = $name['first_name'] . " " . $name['last_name']; //create session variables for the user's name and role
                    $_SESSION['role'] = 'student';
                    $query2 = "SELECT student_id FROM students, login WHERE login.login_id = students.login_id";
                    $result2 = $conn ->query($query2); // execute query
                    $id = $result2->fetch_assoc();
                    $_SESSION['login_id'] = $id['student_id']; //assign student id to a session variable
                    header("Location: ../Dashboards/studentdash.php");
                    exit();
                case 'student': //rest of the code is similar to above case
                    $query = "SELECT first_name, last_name FROM students, login WHERE login.login_id = students.login_id";
                    $result = $conn ->query($query); // execute query
                    $name = $result->fetch_assoc();
                    $_SESSION['name'] = $name['first_name'] . " " . $name['last_name'];
                    $_SESSION['role'] = 'student';
                    $query2 = "SELECT student_id FROM students, login WHERE login.login_id = students.login_id";
                    $result2 = $conn ->query($query2); // execute query
                    $id = $result2->fetch_assoc();
                    $_SESSION['login_id'] = $id['student_id'];
                    header("Location: ../Dashboards/studentdash.php");
                    exit();
                default: //error message for incorrect role
                    echo "Incorrect Role.";
                }   
            }
        }
         echo "Invalid email or password."; //error message for invalid email or password
    }            
}