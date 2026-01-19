<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>dashboard</title>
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
    <div class="content">
        <div class="container dashboard-container">
            <h2>Dashboard</h2>
            <p class="mb-4">Quick overview. Click a box to manage items.</p>

            <div class="row g-3">
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="Students.html" class="dashboard-link">
                        <div class="dash-card p-3 d-flex align-items-center">
                            <div class="icon bg-students">👩‍🎓</div>
                            <div class="ms-3">
                                <h5>Students</h5>
                                <p class="count">120</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="Teachers.html" class="dashboard-link">
                        <div class="dash-card p-3 d-flex align-items-center">
                            <div class="icon bg-teachers">👨‍🏫</div>
                            <div class="ms-3">
                                <h5>Teachers</h5>
                                <p class="count">25</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="Classes.html" class="dashboard-link">
                        <div class="dash-card p-3 d-flex align-items-center">
                            <div class="icon bg-classes">🏫</div>
                            <div class="ms-3">
                                <h5>Classes</h5>
                                <p class="count">18</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="Exams.html" class="dashboard-link">
                        <div class="dash-card p-3 d-flex align-items-center">
                            <div class="icon bg-exams">📝</div>
                            <div class="ms-3">
                                <h5>Exams</h5>
                                <p class="count">5</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="branch.html" class="dashboard-link">
                        <div class="dash-card p-3 d-flex align-items-center">
                            <div class="icon bg-branches">📍</div>
                            <div class="ms-3">
                                <h5>Branches</h5>
                                <p class="count">3</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <a href="#" class="dashboard-link">
                        <div class="dash-card p-3 d-flex align-items-center">
                            <div class="icon bg-results">🏆</div>
                            <div class="ms-3">
                                <h5>Results</h5>
                                <p class="count">—</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

        </div>
    </div>

</body>

</html>