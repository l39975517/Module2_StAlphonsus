<?php
session_start();
//READ ME
//due to the similiarties between the student and parent login files 
// the comments have been kept to a minimum and only appear in the student login file
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Parent Login</title>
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
                    switch ($user['role']) {
                    case 'Parent':
                        $query = "SELECT parent_first_name, parent_last_name FROM parents WHERE login.login_id = parents.login_id";
                        $result = $conn ->query($query); // execute query
                        $name = $result->fetch_assoc();
                        $_SESSION['name'] = $name['parent_first_name'] . " " . $name['parent_last_name'];
                        $_SESSION['role'] = 'parent';
                        $query2 = "SELECT parent_id FROM parents, login WHERE login.login_id = parents.login_id";
                        $result2 = $conn ->query($query2); // execute query
                        $id = $result2->fetch_assoc();
                        $_SESSION['login_id'] = $id['parent_id'];
                        header("Location: ../Dashboards/parentdash.php");
                        exit();
                    case 'parent':
                        $query = "SELECT parent_first_name, parent_last_name FROM parents, login WHERE login.login_id = parents.login_id";
                        $result = $conn ->query($query); // execute query
                        $name = $result->fetch_assoc();
                        $_SESSION['name'] = $name['parent_first_name'] . " " . $name['parent_last_name'];
                        $_SESSION['role'] = 'parent';
                        $query2 = "SELECT parent_id FROM parents, login WHERE login.login_id = parents.login_id";
                        $result2 = $conn ->query($query2); // execute query
                        $id = $result2->fetch_assoc();
                        $_SESSION['login_id'] = $id['parent_id'];
                        header("Location: ../Dashboards/parentdash.php");
                        exit();

                    default:
                        echo "Incorrect Role.";
                }
                
            }
            
           
            
        }
         echo "Invalid username or password.";
    }            
}