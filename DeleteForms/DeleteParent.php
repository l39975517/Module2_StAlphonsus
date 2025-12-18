<?php 
session_start(); //starts the sessions
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Parent Delete Form</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/Dashboard.css">
    </head>
    <?php include "../database_connect.php"; 
    // READ ME:
    // For Navbar and head comments, please refer to Welcome.html
    
    ?>
    <body>
        <nav class="navbar">
            <div class="container-fluid">
                <a class="navbar-brand" href="../Welcome.html" style="color: black; font-size: 30px;">
                    <img src="../Images/logo.png" alt="Academy of Knowledge Logo" width="200" height="160">
                    St Alphonsus Primary School
                </a>
                <?php echo ("Welcome, " . $_SESSION['name'] . "<br>"); //displays user name and role through session superglobals ?>
                <?php echo ("Role: " . $_SESSION['role']); ?>
            </div>
        </nav>
        <div class="container">
            <h2>Parent Delete Form</h2>
            <form method="POST" action="" onsubmit="return confirmDeletion();"> <!-- On submit, call confirmDeletion() to confirm the delete -->
                <div class ="mb-3">
                    <label for="ParentSelect" class="form-label">Select Parent</label> <!-- Creates Dropdown -->
                    <select class="form-select" id="ParentSelect" name="ParentSelect" required>
                        <option value="" disabled selected>-- Select Parent --</option><!--Sets a base value as the default which has no value -->
                        <?php
                        $query =" SELECT parent_id, parent_first_name, parent_last_name FROM parents "; // Query to select parent details
                        $result = $conn->query($query); // Execute query
                        $allresults = $result->fetch_all(MYSQLI_ASSOC); // Fetch all results as array
                            foreach ($allresults as $row){
                        ?> 
                        <option value="<?php echo( $row['parent_id'] . " " .$row['parent_first_name'] . " " . $row['parent_last_name']); ?>">
                            <?php echo( $row['parent_id'] . " " .$row['parent_first_name'] . " " . $row['parent_last_name']); ?>
                        </option>
                        <?php
                            // ^^ FOR EACH result in the array, populate the dropdown with parent ID, first name and last name
                            //End of foreach loop    
                        }
                        ?>
                    </select>
                    <input type="submit" class="btn btn-danger" value="Delete Parent" name="deleteParent"> <!-- Submit button to delete parent -->
                </div>
            </form>
        </div>
    </body>
    <script>
        function confirmDeletion() { // JavaScript function to confirm deletion
            return confirm("Are you sure you want to delete this parent? All Details will be removed from this database.");
        } //returns a pop-up to confirm the deletion as a security measure
    </script>
</html>
<?php
    if(isset($_POST['deleteParent'])){ // Check if the button was pressed
        $deleteParent = $_POST['ParentSelect'];
        $temp= explode(" ", $deleteParent); // split the variable into an array
        $PARENTid = (int)$temp[0]; //retrieve the first element (ID) and force it to an integer
        echo($PARENTid);
        $query = "DELETE FROM parents WHERE parent_id = '$PARENTid'";
        $result = $conn->query($query);
         // Execute delete query
         // checks the delete was a success, if it was, alert the user, if not display error message
        if ($result) {
            echo "<script>alert('Parent deleted successfully.'); window.location.href = 'DeleteParent.php';</script>";
        } else {
            echo "<script>alert('Error deleting parent: " . $conn->error . "');</script>";
        }
    }
?>