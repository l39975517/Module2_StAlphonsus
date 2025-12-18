<?php
session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <title>Admin Login</title>
        <link rel="stylesheet" href="../CSS/Signin.css">
    </head>
<body>
    <row>
        <nav class="navbar">
            <div class="container-fluid">
                <a class="navbar-brand" href="../Welcome.html" style="color: black; font-size: 30px;">
                    <img src="../Images/logo.png" alt="Academy of Knowledge Logo" width="200" height="160">
                    St Alphonsus Primary School
                </a>
            </div>
        </nav>
    </row>
        <row>
            <h1>Login Form</h1>
        </row>
        <row>
    <form method="POST">
        <div class="mb-3">
        <label for="email">Email:</label>
        <input type="text" id="email" name="email" required><br><br>
        </div>
        <div class="mb-3">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>
        </div>
        <div class="mb-3">
        <label for="job_role">Job Role:</label>
        <select id="job_role" name="job_role" required>
            <option value="admin">Admin</option>
        </select><br><br>
        </div>
        <div class="mb-3">
        <label for="security_code">Security Code:</label>
        <input type="text" id="security_code" name="security_code" required><br><br>
        </div>
        <div class="mb-3">
        <input type="submit" class="btn" value="Login">
        </div>
    </form>
    </row>
    </body>
</html>
<?php
include "../database_connect.php";
$query = "SELECT * FROM login"; // SQL query to fetch all records
$result = $conn ->query($query); // execute query
$all_users = $result->fetch_all(MYSQLI_ASSOC); // fetch all records as associative array
?>
<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(empty($_POST['email']) || empty($_POST['password'])) {
        echo "Both fields are required.";
    } 
    else {
        $email = $_POST['email'];
        $password = $_POST['password'];
        $temp = false;
        foreach ($all_users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                $temp = true;
                if ($user['security_code'] === $_POST['security_code']) {
                    $temp = false;
                    switch ($user['role']) {
                    case 'admin':
                        $query = "SELECT first_name, last_name FROM teachers WHERE login.login_id = teachers.login_id";
                        $result = $conn ->query($query); // execute query
                        $name = $result->fetch_assoc();
                        $_SESSION['name'] = $name['first_name'] . " " . $name['last_name'];
                        $_SESSION['role'] = 'admin';
                        header("Location: ../Dashboards/admindash.php");
                        exit();
                    case 'Admin':
                        $query = "SELECT first_name, last_name FROM teachers, login WHERE login.login_id = teachers.login_id";
                        $result = $conn ->query($query); // execute query
                        $name = $result->fetch_assoc();
                        $_SESSION['name'] = $name['first_name'] . " " . $name['last_name'];
                        $_SESSION['role'] = 'admin';
                        header("Location: ../Dashboards/admindash.php");
                        exit();

                    default:
                        echo "Incorrect Role.";
                    }
                }
                else {
                        echo "Incorrect Security Code.";
                }
            }
            
           
            
        }
         echo "Invalid username or password.";
    }            
}