<?php
include "../database_connect.php";
//READ ME
//Due to similiarities in the forms
//refer to comments in StudentUpdate.php for explanation of code
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $teacher_id = $_POST['StaffSelect'];
    $query =" UPDATE teachers SET ";
    if(!empty($_POST["firstName"]))
    {
        $firstName = $_POST["firstName"];
        $query = $query."first_name = '$firstName', ";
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
    if(!empty($_POST["email"]))
    {
        $email = $_POST["email"];
        $query = $query."email = '$email', ";
    }
    if(!empty($_POST["phone"]))
    {
        $phone = $_POST["phone"];
        $query = $query."phone = '$phone', ";
    }
    if(!empty($_POST["medical"]))
    {
        $medical = $_POST["medical"];
        $query = $query."medical = '$medical', ";
    }
    if(!empty($_POST["school_email"]))
    {
        $schoolEmail = $_POST["school_email"];
        $query = $query."school_email = '$schoolEmail', ";
    }
    if(!empty($_POST["JobSelect"]))
    {
        $jobType = $_POST["JobSelect"];
        $query = $query."job_type = '$jobType', ";
        
    }

    $query = substr($query, 0, -2); // Remove trailing comma and space
    $query = $query." WHERE teacher_id = '$teacher_id'";
    $conn->query($query);
    echo("Updated Successfully<br>");
    header("Location: UpdateStaff.php");    
    exit();
}
?>