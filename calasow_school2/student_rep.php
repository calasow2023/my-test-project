<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students_report</title>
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
    <div class="container col-md-8 mt-5">
        <h3>student report</h3>
        <table class="table table-bordered mt-5" border="1">
            <tr>
                <th>std_id</th>
                <th>name</th>
                <th>tell</th>
                <th>address</th>
                <th>class_id</th>
                <th>mother_name</th>
                <th>mother_tell</th>
                <th>contact_tell</th>
                <th>parent_name</th>
                <th>POB</th>
                <th>DOB</th>
                <th>description</th>
                <th>date</th>
            </tr>
            <?php
include 'conn.php';

$sql="SELECT std_id,name,tell,address,class_id,mother_name,mother_tell,contact_tell,parent_name,POB,DOB,description,date FROM  `students`";

$result = mysqli_query($conn, $sql);

$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);

foreach ($rows as $row) {
    echo "<tr>";
    echo "<td>" . $row['std_id'] . "</td>" ;
    echo "<td>" . $row['name'] . "</td>" ;
    echo "<td>" . $row['tell'] . "</td>" ;  
    echo "<td>" . $row['address'] . "</td>" ;
    echo "<td>" . $row['class_id'] . "</td>" ;
    echo "<td>" . $row['mother_name'] . "</td>" ;
    echo "<td>" . $row['mother_tell'] . "</td>" ;
    echo "<td>" . $row['contact_tell'] . "</td>" ;
    echo "<td>" . $row['parent_name'] . "</td>" ;
    echo "<td>" . $row['POB'] . "</td>" ;
    echo "<td>" . $row['DOB'] . "</td>" ;
    echo "<td>" . $row['description'] . "</td>" ;
    echo "<td>" . $row['date'] . "</td>" ;
    echo "</tr>";

}
?>
        </table>
    </div>




</body>

</html>