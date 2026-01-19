<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>students_charge</title>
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

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8">
                <h3>students_charge form</h3>
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="std_id" class="form-label">std_id</label>
                            <input id="std_id" type="number" name="std_id" class="form-control"
                                placeholder="Enter student id">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input id="name" type="text" name="name" class="form-control"
                                placeholder="Enter student name">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="tell" class="form-label">amount</label>
                            <input id="tell" type="number" name="amount" class="form-control"
                                placeholder="Enter amount 2$00">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-4 mb-3">
                            <label for="address" class="form-label">month</label>
                            <input id="address" type="month" name="month" class="form-control" placeholder="june">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="class_id" class="form-label">year</label>
                            <input id="class_id" type="number" name="year" class="form-control" placeholder="year 2024">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="mother_name" class="form-label">type</label>
                            <input id="mother_name" type="text" name="type" class="form-control"
                                placeholder="Enter amount type">
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="mother_tell" class="form-label">description</label>
                            <input id="mother_tell" type="text" name="description" class="form-control"
                                placeholder="Enter your description">
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-12">
                            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                        </div>
                    </div>
                </form>

                <?php
                if (isset($_POST['submit'])) {
                    include 'conn.php';
                    $std_id  = $_POST['std_id']?? '';
                    $name = $_POST['name'] ?? '';
                    $amount  = $_POST['amount'] ?? '';  
                    $month = $_POST['month'] ?? '';
                    $year = $_POST['year'] ?? '';
                    $type = $_POST['type'] ?? '';
                    $description = $_POST['description'] ?? '';
                    
               
                    

                  
                    $sql = "INSERT INTO std_charge(std_id, name, amount, month, year, type, description) VALUES ('$std_id', '$name', '$amount', '$month', '$year', '$type', '$description')";
                  
                    if (mysqli_query($conn, $sql)) {
                        echo "<p class=\"text-success\">Data inserted successfully!</p>";
                    } else {
                        echo "<p class=\"text-danger\">Error: " . mysqli_error($conn) . "</p>";
                    }
                }
                ?>

            </div>
        </div>
    </div>

</body>

</html>