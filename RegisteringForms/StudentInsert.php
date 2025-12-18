<?php
include "../database_connect.php"; // Include database connection
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["lastName"])){ //checks if the form is submitted and if the lastname field is set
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
    if(!empty($_POST["MedicalConditions"]) && strlen($_POST["MedicalConditions"]) > 255)
    {
        echo("Medical Conditions cannot exceed 255 characters");
        die;
    }
    if(empty($_POST["parentSelect"]))
    {
        echo("Please select a parent from the list");
        die;
    } 
    if(empty($_POST["gender"]))
    {
        echo("Please select a gender from the list");
        die;
    }
    // All of the above is validation for the required form fields
    // They check presence, length and format where required.
    // classSelect is the class_id (from the dropdown value)
    $classID = (int) $_POST["classSelect"];


    $fname = mysqli_real_escape_string($conn, $_POST["firstName"]);
    $lname = $_POST["lastName"];
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $phone = $_POST["phone"];
    $address = mysqli_real_escape_string($conn, $_POST["address"]);
    $postcode = mysqli_real_escape_string($conn, $_POST["postcode"]);
    $dob = mysqli_real_escape_string($conn, $_POST["dob"]);
    $PoB = mysqli_real_escape_string($conn, $_POST["placeOfBirth"]);
    $gender = $_POST["gender"];
    $parentID = mysqli_real_escape_string($conn, $_POST["parentSelect"]);
    $medicalConditions = mysqli_real_escape_string($conn, $_POST["MedicalConditions"]);
    // If there are no validation, the data is sanitized and stored in variables

    $query = "INSERT INTO students (first_name, last_name, birth_date, place_of_birth, gender,
    address, post_code, email, phone, medical, class_id) 
    VALUES ('$fname', '$lname', '$dob', '$PoB', '$gender', '$address', 
    '$postcode', '$email', '$phone', '$medicalConditions', '$classID')";
    // All data is inserted into a new student record in the database


    if($conn->query($query)){
        $query = "SELECT student_id FROM students WHERE first_name = '$fname' AND last_name = '$lname'";
        $result = $conn->query($query); //If the query runs, the newest student added, is selected
        $temp = $result->fetch_assoc();
        end($temp);
        $StdID = $temp["student_id"]; //the student id is stored in a variable to be used in the next query

        $temp= explode(" ", $parentID); //seperates values from the parent dropdown list into an array
        $PARENTid = (int)$temp[0]; //assigns a value to the first index of the array (Parent ID)

        $query = "INSERT INTO parent_student (parent_id, student_id)
        VALUES ('$PARENTid', '$StdID')"; //query to insert the data into the junction table

        if ($conn->query($query)){ //If the query is successful AND if the new query is successful, the junction table is updated
            echo("<br><br>");
            echo("Student Added Successfully");
            echo("<br><br>");
            echo("Junction table updated successfully");

            $query = "INSERT INTO login (email, password, role) VALUES ('$email', 'password123', 'student')"; //create login for student
            if ($conn->query($query)){
                echo("<br><br>");
                echo("Login Created Successfully with default password 'password123'"); //debug message
                $query1 = "SELECT login_id FROM login WHERE email = '$email'"; //selects the new login id where the email is the entered email
                $result = $conn->query($query1);//runs query
                $temp = $result->fetch_assoc()['login_id']; //fetches result and stores ID in variable
                $query2 = "UPDATE students SET login_id = '$temp' WHERE email = '$email'"; //updates the student record with the login id
                if($conn->query($query2)){//runs query
                    echo("<br><br>");
                    echo("Login id Updated Successfully");//debug message
                    header("Location: StudentRegister.php");//redirects back to student registration form
        exit();
                }
            }
        }
        else{
            echo("Error adding student: " . $conn->error); //error message if junction table query fails

        }
    }
}
