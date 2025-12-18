<?php
include "../database_connect.php"; // Include database connection
$time_start = microtime(true);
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
    if(empty($_POST["gender"]))
    {
        echo("Please select a gender");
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
    if(!empty($_POST["placeOfBirth"]) && strlen($_POST["placeOfBirth"]) > 50)
    {
        echo("Place of Birth cannot exceed 50 characters");
        die;
    }

    $fname = $_POST["firstName"];
    $lname = $_POST["lastName"];
    $dob = $_POST["dob"];
    $PoB = $_POST["placeOfBirth"];
    $gender = $_POST["gender"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $medical = $_POST["medicalConditions"];
    $address = $_POST["address"];
    $postcode = $_POST["postcode"];

    $query = "INSERT INTO applicant (first_name, last_name, birth_date, place_of_birth, gender,
    address, post_code, email, phone, medical) 
    VALUES ('$fname', '$lname', '$dob', '$PoB', '$gender', '$address', '$postcode', '$email', '$phone', '$medical')";
    if ($conn->query($query)){
        echo("Applicant Added Successfully");
        header("Location: ApplicantRegister.php");    
        exit();   
    }
    else{
        echo("Error adding applicant: " . $conn->error);
    }
}
