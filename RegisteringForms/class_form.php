<?php 
session_start();
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Class Registration</title>
        <link rel="stylesheet" type="text/css" href="styles.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        <link rel="stylesheet" href="../CSS/Dashboard.css">
        <?php include "../database_connect.php"; ?>
    </head>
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
        <!-- 
        READ ME
        This is the Class Registration Form.
        For the comments of this form, please refer to StudentRegister.php
        -->
        <div class="container">
            <h2>Class Registration Form</h2>
            <form method = "POST" action="classInsert.php">
                <div class="mb-3">
                    <label for="year" class="form-label">Student Year</label>
                    <input type="text" class="form-control" id="year" name="year" required placeholder="Enter the student year">
                </div>
                <div class="mb-3">
                    <label for="set" class="form-label">Set</label>
                    <input type="text" class="form-control" id="set" name="set" required placeholder="Enter the set">
                </div>
                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <select class="form-select" id="subject" name="subject" required>
                        <option value="" selected>-- Select Subject --</option>
                        <?php
                            $query = "SELECT subject_name FROM subjects";
                            $result = $conn->query($query);
                            if ($result && $result->num_rows > 0) {
                                $all_jobs = $result->fetch_all(MYSQLI_ASSOC);
                                foreach ($all_jobs as $row){
                        ?>
                        <option value="<?php echo $row['subject_name']; ?>"><?php echo $row['subject_name']; ?></option>
                        <?php
                                }
                            } else {
                                echo "<option>No subjects found</option>";
                            }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Create Class</button>
            </form>
        </div>
    </body>
</html>