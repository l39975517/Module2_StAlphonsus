<?php 
session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Applicant Delete Form</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/dashboard.css">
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
            <h2>Applicant Delete Form</h2>
            <form method="POST" action="" onsubmit="return confirmDeletion();">
                <div class ="mb-3">
                    <label for="ApplicantSelect" class="form-label">Select Applicant</label>
                    <select class="form-select" id="ApplicantSelect" name="ApplicantSelect" required>
                        <option value="" disabled selected>-- Select Applicant --</option>
                        <?php
                        $query =" SELECT applicant_id, first_name, last_name FROM applicant ";
                        $result = $conn->query($query);
                        $allresults = $result->fetch_all(MYSQLI_ASSOC);
                            foreach ($allresults as $row){
                        ?>
                        <option value="<?php echo( $row['applicant_id'] . " " .$row['first_name'] . " " . $row['last_name']); ?>">
                            <?php echo( $row['applicant_id'] . " " .$row['first_name'] . " " . $row['last_name']); ?>
                        </option>
                        <?php
                            }
                        ?>
                    </select>
                    <input type="submit" class="btn btn-danger" value="Delete Applicant" name="deleteApplicant">
                </div>
            </form>
        </div>
    </body>
    <script>
        function confirmDeletion() {
            return confirm("Are you sure you want to delete this parent? All Details will be removed from this database.");
        }
    </script>
</html>
<?php
    if(isset($_POST['deleteApplicant'])){
        $deleteApplicant = $_POST['ApplicantSelect'];
        // Delete applicant record
        $temp= explode(" ", $deleteApplicant);
        $APPLICANTid = (int)$temp[0];
        echo($APPLICANTid);
        $query = "DELETE FROM applicant WHERE applicant_id = '$APPLICANTid'";
        $result = $conn->query($query);

        if ($result) {
            echo "<script>alert('Applicant deleted successfully.'); window.location.href = 'DeleteApplicant.php';</script>";
        } else {
            echo "<script>alert('Error deleting applicant: " . $conn->error . "');</script>";
        }
    }
?>