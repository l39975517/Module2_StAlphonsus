<?php
session_start();
include "../database_connect.php";
$query = "SELECT * FROM login"; // SQL query to fetch all records
$result = $conn ->query($query); // execute query
$all_users = $result->fetch_all(MYSQLI_ASSOC); // fetch all records as associative array
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Staff Sign In</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/SignIn.css">
        <script src="../JS/staffsignin.js"></script>
    </head>
    <body>
        <nav class="navbar">
            <div class="container-fluid">
                <a class="navbar-brand" href="../Welcome.html" style="color: black; font-size: 30px;">
                    <img src="../Images/logo.png" alt="Academy of Knowledge Logo" width="200" height="160">
                    St Alphonsus Primary School
                </a>
            </div>
        </nav>
        <div class="container">
            <h2>Staff Sign In</h2>
            <form id="staffform" name="staffform" method="POST">
                <div class="mb-3">
                    <label for="staffEmail" class="form-label">Staff Email</label>
                    <input type="text" class="form-control" id="staffEmail" name="staffEmail" required placeholder="Enter your staff Email">
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required placeholder="Enter your password">
                </div>
            <input type="submit" value="Login">
            </form>
        </div>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(empty($_POST['staffEmail']) || empty($_POST['password'])) {
        echo "Both fields are required.";
    } 
    else {
        $email = $_POST['staffEmail'];
        $password = $_POST['password'];
        $temp = false;
        foreach ($all_users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                $temp = true;
                switch ($user['role']) {
                case 'Staff':
                    $query = "SELECT first_name, last_name FROM teachers, login WHERE login.login_id = teachers.login_id";
                    $result = $conn ->query($query); // execute query
                    $name = $result->fetch_assoc();
                    $_SESSION['name'] = $name['first_name'] . " " . $name['last_name'];
                    $_SESSION['role'] = 'teacher';
                    header("Location: ../Dashboards/staffdash.php");
                    exit();
                case 'staff':
                    $query = "SELECT first_name, last_name FROM teachers, login WHERE login.login_id = teachers.login_id";
                    $result = $conn ->query($query); // execute query
                    $name = $result->fetch_assoc();
                    $_SESSION['name'] = $name['first_name'] . " " . $name['last_name'];
                    $_SESSION['role'] = 'teacher';
                    header("Location: ../Dashboards/staffdash.php");
                    exit();
                default:
                    echo "Incorrect Role.";
                }   
            }
        }
         echo "Invalid email or password.";
    }            
}
?>
        <br>
        <div class="row text-center">
            <p>If you are a member of Administration, please use the button below</p>
            <a href="admin_login.php"><button class="btn btn-secondary" id="AdminButton">Administration Portal</button></a>
        </div>
    </body>
</html>