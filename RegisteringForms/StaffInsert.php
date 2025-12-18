<?php
include "../database_connect.php"; // Include database connection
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
    if(empty($_POST["schoolEmail"]) || strlen($_POST["schoolEmail"])> 50 || !str_contains($_POST["schoolEmail"], "@"))
    {
        echo("Email is required, cannot exceed 50 characters and must contain an @ and . symbol");
        die;
    }
    if(!empty($_POST["phone"]) && (strlen($_POST["phone"]) > 20 || !is_numeric($_POST["phone"])))
    {
        echo("Enter a valid Phone Number");
        die;
    }
    if(empty($_POST["BirthDate"]))
    {
        echo("Please Choose a date");
        die;
    }
    if(empty($_POST["PlaceOfBirth"]) || strlen($_POST["PlaceOfBirth"]) > 100)
    {
        echo("Place of Birth is required and cannot exceed 100 characters");
        die;
    }
    if(empty($_POST["gender"]))
    {
        echo("Please Choose a gender");
        die;
    }
    if(empty($_POST["Address"]) || strlen($_POST["Address"]) > 100)
    {
        echo("Address is required and cannot exceed 100 characters");
        die;
    }
    if(empty($_POST["PostCode"]) || strlen($_POST["PostCode"]) > 10)
    {
        echo("Postcode is required and cannot exceed 10 characters");
        die;
    }
    if(!empty($_POST["MedicalConditions"]) && strlen($_POST["MedicalConditions"]) > 255)
    {
        echo("Medical Conditions cannot exceed 255 characters");
        die;
    }
    if(empty($_POST["JobType"]))
    {
        echo("Please Choose a Job Type");
        die;
    }
    // Above is validation to check that data is correct and in the limits

    $fname = $_POST["firstName"];
    $lname = $_POST["lastName"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["Address"];
    $postcode = $_POST["PostCode"];
    $dob = $_POST["BirthDate"];
    $jobT = $_POST["JobType"];
    $PoB = $_POST["PlaceOfBirth"];
    $gender = $_POST["gender"];
    $medical = $_POST["MedicalConditions"];
    $schoolEmail = $_POST["schoolEmail"];
    //if the data is there and it passes the validation, it gets stored into variables

    // Inserts the new staff member into the staff table
    $query = "INSERT INTO teachers (first_name, last_name, birth_date, place_of_birth, gender,
    address, post_code, email, phone, medical,  school_email, job_type)
    VALUES ('$fname', '$lname', '$dob', '$PoB', '$gender', '$address', '$postcode', '$email', '$phone', '$medical',
    '$schoolEmail', '$jobT')";
    if ($conn->query($query)){
        echo("Staff Member Added Successfully"); //tells the user if the staff member was added successfully
        if($jobT == "Administrator"){ // if the job type is an admin, they get admin credentials
            $safeEmail = mysqli_real_escape_string($conn, $email);
            $loginSql = "INSERT INTO login (email, password, role, security_code) VALUES ('$safeEmail', 'password123', 'Admin', '123456') ON DUPLICATE KEY UPDATE login_id = LAST_INSERT_ID(login_id)"; 
            //runs a query to check if there is a duplicate ID, if there is it just uses that ID instead of creating a new one
            if ($conn->query($loginSql)){
                $loginId = $conn->insert_id;
                echo("<br><br>");
                echo("Login created or found (login_id: " . $loginId . ") with default password 'password123'");
                $query2 = "UPDATE teachers SET login_id = $loginId WHERE email = '$safeEmail'";
                if($conn->query($query2)){
                    echo("<br><br>");
                    echo("Login id Updated Successfully");
                } else {
                    echo("<br><br>");
                    echo("Failed to update teacher with login id: " . $conn->error);
                }
            } else {
                echo("<br><br>");
                echo("Error creating login: " . $conn->error);
            }
        }
        else{
            $safeEmail = mysqli_real_escape_string($conn, $email);
            $loginSql = "INSERT INTO login (email, password, role) VALUES ('$safeEmail', 'password123', 'Staff') ON DUPLICATE KEY UPDATE login_id = LAST_INSERT_ID(login_id)";
            if ($conn->query($loginSql)){
                $loginId = $conn->insert_id;
                echo("<br><br>");
                echo("Login created or found (login_id: " . $loginId . ") with default password 'password123'");
                $query2 = "UPDATE teachers SET login_id = $loginId WHERE email = '$safeEmail'";
                if($conn->query($query2)){
                    echo("<br><br>");
                    echo("Login id Updated Successfully");
                    header("Location: StaffRegister.php");    
        exit();
                } else {
                    echo("<br><br>");
                    echo("Failed to update teacher with login id: " . $conn->error);
                }
            } else {
                echo("<br><br>");
                echo("Error creating login: " . $conn->error);
            }
        }
    }
    else{
        echo("Error adding staff member: " . $conn->error);
    }
}
