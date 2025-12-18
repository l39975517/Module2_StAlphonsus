<?php
include "../database_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") { //check if the form is submitted
    $student_id = $_POST['studentSelect']; //assign variable to selected student
    $query =" UPDATE students SET "; //start of update query
    if(!empty($_POST["firstName"])) //validating the data is entered
    {
        $firstName = $_POST["firstName"]; //assigning variable to entered data that passes validation
        $query = $query."first_name = '$firstName', "; //adds the variable to the query
    }
    if(!empty($_POST["lastName"]))
    {
        $lastName = $_POST["lastName"];
        $query = $query."last_name = '$lastName', ";
    }
    if(!empty($_POST["address"]))
    {
        $address = $_POST["address"];
        $query = $query."address = '$address', ";
    }
    if(!empty($_POST["postcode"]))
    {
        $postcode = $_POST["postcode"];
        $query = $query."post_code = '$postcode', ";
    }
    if(!empty($_POST["medical"]))
    {
        $medical = $_POST["medical"];
        $query = $query."medical = '$medical', ";
    }
    if(!empty($_POST["classSelect"]))
    {
        $classID = $_POST["classSelect"];
        $query = $query."class_id = '$classID', ";
    }

    $query = substr($query, 0, -2); // Remove trailing comma and space
    $query = $query." WHERE student_id = '$student_id'"; //adds the where clause to the query
    $conn->query($query); //executes the query
    echo("Updated Successfully<br>"); //debugging message
    header("Location: UpdateStudent.php");//redirects back to update form
    exit();
}