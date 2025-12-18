<?php
include "../database_connect.php"; // Include database connection
// READ ME
// Due to the similarity of this form, please view the comments in StudentInsert.php
if ($_SERVER["REQUEST_METHOD"] == "POST"){
    if(!empty($_POST["year"]) && strlen($_POST["year"]) >1 )
    {
        echo ("Please pick a number between 1-6");
        die;
    }
    
    if(!empty($_POST["set"]) && (strlen($_POST["set"]) > 1))
    {
        echo("Enter a valid Set");
        die;
    }
    if(empty($_POST["subject"]))
    {
        echo "Please Choose a subject";
        die;
    }
    
    $subject = mysqli_real_escape_string($conn, $_POST["subject"]);
    $query = "SELECT subject_id FROM subjects WHERE subject_name = '$subject'";
    $result = $conn->query($query);
    $row = $result->fetch_assoc();
    $subjectID = $row["subject_id"];
    echo ($subjectID);

    $year = $_POST["year"];
    $set = $_POST["set"];
    $subject = $_POST["subject"];
    

    $query = "INSERT INTO class (year, `set`, subject_id) VALUES ('$year', '$set', '$subjectID')";
    if ($conn->query($query)){
        echo("Class Created Successfully");
        header("Location: class_form.php");    
        exit();
    }
    else{
        echo("Error Creating Class" );
    }
}?>
