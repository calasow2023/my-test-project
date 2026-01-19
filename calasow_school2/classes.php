<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>classes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <?php $cssPath = 'style.css'; ?>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="d-flex justify-content-between align-items-center px-3">
        <div>
            <img src="imges/schol_logo.png" alt="">
            <h1>calasow school</h1>
        </div>
        <div class="logout">
            <a href="logout.php" style="color:inherit; text-decoration:none;">logout</a>
        </div>
    </header>

    <div class="sidebar">
        <ul>
            <li><a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            <li><a href="branch.php"><i class="bi bi-geo-alt"></i> Branchs</a></li>
            <li><a href="branch_report.php"><i class="bi bi-file-earmark-text"></i> Branch Report</a></li>
            <li><a href="students.php"><i class="bi bi-people"></i> Students</a></li>
            <li><a href="student_rep.php"><i class="bi bi-file-earmark-text"></i> Students_report</a></li>
            <li><a href="std_charge.php"><i class="bi bi-wallet2"></i> Students_charge</a></li>
            <li><a href="std_payment.php"><i class="bi bi-receipt"></i> Students_payment</a></li>
            <li><a href="Teachers.php"><i class="bi bi-person-badge"></i> Teachers</a></li>
            <li><a href="employee.php"><i class="bi bi-person-badge"></i> employee</a></li>
            <li><a href="employee_rep.php"><i class="bi bi-person-badge"></i> employee_rep</a></li>
            <li><a href="Classes.php"><i class="bi bi-building"></i> Classes</a></li>
            <li><a href="class_rep.php"><i class="bi bi-file-earmark-text"></i> Classes_report</a></li>
            <li><a href="subjects.php"><i class="bi bi-book"></i>subjects</a></li>
            <li><a href="subjects_rep.php"><i class="bi bi-file-earmark-text"></i> Subjects_report</a></li>
            <li><a href="Exams.php"><i class="bi bi-journal-text"></i> Exams</a></li>
            <li><a href="#"><i class="bi bi-trophy"></i> Results</a></li>
        </ul>

    </div>

    </div>
    <div class="container col-md-8 mt-5">
        <h3>calasses form </h3>
        <form action="" method="POST">
            <div class="row">
                <div class="col md-4">
                    <label for="form-label">id</label>
                    <input type="number" class="form-control" name="id" placeholder="Enter class id">
                </div>
                <div class="col md-4">
                    <label for="form-label">name </label>
                    <input type="text" class="form-control" name="name" placeholder="Enter the name">
                </div>
                <div class="col md-2">
                    <label for="form-label">level_id</label>
                    <input type="number" class="form-control" name="level_id" placeholder="Enter your level_id">
                </div>
            </div>
            <div class="row">
                <div class="col md-12 sm-4 mt-3">
                    <div class="form-group">
                        <label for="form-label">branch_id</label>
                        <input type="number" class="form-control" name="branch_id" placeholder="branch_id">
                    </div>
                </div>


            </div>
            <div>

                <button type="submit" name="submit" class="btn btn-primary mt-3">Submit</button>

            </div>
            <?php
if (isset($_POST['submit'])) {
    // Include your connection file
    include 'conn.php'; // Ensure conn.php defines $binka using mysqli_connect()

    // Get form data
    
    $id = $_POST['id'];
    $name = $_POST['name'];
    $level_id = $_POST['level_id'];
    $branch_id = $_POST['branch_id'];
    
    

    


    // Insert query (procedural style)

   $sql="INSERT INTO classes(id, name, level_id, branch_id) VALUES ('$id','$name','$level_id','$branch_id')";
    if (mysqli_query($conn, $sql)) {
        echo "<p>Data inserted successfully!</p>";
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>

        </form>
    </div>





</body>

</html>