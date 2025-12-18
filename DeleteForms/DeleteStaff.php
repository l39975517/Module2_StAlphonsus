<?php 
session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Staff Delete Form</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/Dashboard.css">
    </head>
    <?php include "../database_connect.php"; 
    // READ ME:
    // Due to all the Delete forms being very similar, please refer to the comments in DeleteParent.php
    //
    ?>
    <body>
        <nav class="navbar">
            <div class="container-fluid">
                <a class="navbar-brand" href="../Welcome.html" style="color: black; font-size: 30px;">
                    <img src="../Images/logo.png" alt="Academy of Knowledge Logo" width="200" height="160">
                    St Alphonsus Primary School
                </a>
                <?php echo ("Welcome, " . $_SESSION['name'] . "<br>"); ?>
                <?php echo ("Role: " . $_SESSION['role']); ?>
            </div>
        </nav>
        <div class="container">
            <h2>Staff Delete Form</h2>
            <form method="POST" action="" onsubmit="return confirmDeletion();">
                <div class ="mb-3">
                    <label for="StaffSelect" class="form-label">Select Staff Member</label>
                    <select class="form-select" id="StaffSelect" name="StaffSelect" required>
                        <option value="" disabled selected>-- Select Staff Member --</option>
                        <?php
                        $query =" SELECT teacher_id, first_name, last_name FROM teachers ";
                        $result = $conn->query($query);
                        $allresults = $result->fetch_all(MYSQLI_ASSOC);
                            foreach ($allresults as $row){
                        ?>
                        <option value="<?php echo( $row['teacher_id'] . " " .$row['first_name'] . " " . $row['last_name']); ?>">
                            <?php echo( $row['teacher_id'] . " " .$row['first_name'] . " " . $row['last_name']); ?>
                        </option>
                        <?php
                            }
                        ?>
                    </select>
                    <input type="submit" class="btn btn-danger" value="Delete Staff Member" name="deleteStaff">
                </div>
            </form>
        </div>
    </body>
    <script>
        function confirmDeletion() {
            return confirm("Are you sure you want to delete this Member of Staff? All Details will be removed from this database.");
        }
    </script>
</html>
<?php
    if(isset($_POST['deleteStaff'])){
        $deleteStaff = $_POST['StaffSelect'];
        // Delete staff record
        $temp= explode(" ", $deleteStaff);
        $StaffID = (int)$temp[0];
        echo($StaffID);
        $query = "DELETE FROM teachers WHERE teacher_id = '$StaffID'";
        $result = $conn->query($query);

        if ($result) {
            echo "<script>alert('Staff member deleted successfully.'); window.location.href = 'DeleteStaff.php';</script>";
        } else {
            echo "<script>alert('Error deleting staff member: " . $conn->error . "');</script>";
        }
    }
?>