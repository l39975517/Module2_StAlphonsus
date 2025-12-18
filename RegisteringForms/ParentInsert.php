<?php
include "../database_connect.php"; // Include database connection
// READ ME
// Due to the similarity of this form, please view the comments in StudentInsert.php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["lastName"])){
    if(!empty($_POST["firstName"]) && strlen($_POST["firstName"]) >20 )
    {
        echo ("First Name cannot exceed 20 characters");
        die;
    }
    if(!empty($_POST["lastName"]) && strlen($_POST["lastName"]) > 25 )
    {
        echo ("Last Name cannot exceed 25 characters");
        die;
    }
    if(empty($_POST["email"]) || strlen($_POST["email"])> 50 || !str_contains($_POST["email"], "@"))
    {
        echo("Email is required, cannot exceed 50 characters and must contain an @ and . symbol");
        die;
    }
    if(!empty($_POST["phone"]) && (strlen($_POST["phone"]) > 20 || !is_numeric($_POST["phone"])))
    {
        echo("Enter a valid Phone Number");
        die;
    }
    if(empty($_POST["dob"]))
    {
        echo("Please Choose a date");
        die;
    }
    if(empty($_POST["address"]) || strlen($_POST["address"]) > 100)
    {
        echo("Address is required and cannot exceed 100 characters");
        die;
    }
    if(empty($_POST["postcode"]) || strlen($_POST["postcode"]) > 10)
    {
        echo("Postcode is required and cannot exceed 10 characters");
        die;
    }
    if(!empty($_POST["medicalConditions"]) && strlen($_POST["medicalConditions"]) > 255)
    {
        echo("Medical Conditions cannot exceed 255 characters");
        die;
    }

    $fname = $_POST["firstName"];
    $lname = $_POST["lastName"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $postcode = $_POST["postcode"];
    $dob = $_POST["dob"];
    $occupation = $_POST["occupation"];

    $query = "INSERT INTO parents (parent_first_name, parent_last_name, birth_date,
    address, Postcode, Email, phone_number, Occupation) 
    VALUES ('$fname', '$lname', '$dob', '$address', '$postcode', '$email', '$phone', '$occupation')";
    if ($conn->query($query)){
        echo("Parent Added Successfully");

        $query = "INSERT INTO login (email, password, role) VALUES ('$email', 'password123', 'parent')";
            if ($conn->query($query)){
                echo("<br><br>");
                echo("Login Created Successfully with default password 'password123'");
                $query1 = "SELECT login_id FROM login WHERE email = '$email'";
                $result = $conn->query($query1);
                $temp = $result->fetch_assoc()['login_id'];
                $query2 = "UPDATE parents SET login_id = '$temp' WHERE email = '$email'";
                if($conn->query($query2)){
                    echo("<br><br>");
                    echo("Login id Updated Successfully");
                    header("Location: ParentRegister.php");    
        exit();
                }
            }
    }
    else{
        echo("Error adding parent: " . $conn->error);
    }
}
