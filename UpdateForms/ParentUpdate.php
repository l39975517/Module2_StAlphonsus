<?php
include "../database_connect.php";
//READ ME
//Due to similiarities in the forms
//refer to comments in StudentUpdate.php for explanation of code

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $parent_id = $_POST['ParentSelect'];
    $query =" UPDATE parents SET ";
    if(!empty($_POST["firstName"]))
    {
        $firstName = $_POST["firstName"];
        $query = $query."parent_first_name = '$firstName', ";
    }
    if(!empty($_POST["lastName"]))
    {
        $lastName = $_POST["lastName"];
        $query = $query."parent_last_name = '$lastName', ";
    }
    if(!empty($_POST["address"]))
    {
        $address = $_POST["address"];
        $query = $query."address = '$address', ";
    }
    if(!empty($_POST["postcode"]))
    {
        $postcode = $_POST["postcode"];
        $query = $query."Postcode = '$postcode', ";
    }
    if(!empty($_POST["email"]))
    {
        $email = $_POST["email"];
        $query = $query."email = '$email', ";
    }
    if(!empty($_POST["phone"]))
    {
        $phone = $_POST["phone"];
        $query = $query."phone_number = '$phone', ";
    }
    if(!empty($_POST["Occupation"]))
    {
        $occupation = $_POST["Occupation"];
        $query = $query."Occupation = '$occupation', ";
    }

    $query = substr($query, 0, -2); // Remove trailing comma and space
    $query = $query." WHERE parent_id = '$parent_id'";
    $conn->query($query);
    echo("Updated Successfully<br>");
    header("Location: updateParent.php");    
    exit();
}
?>