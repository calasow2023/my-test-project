<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>clases_report</title>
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

    <?php include __DIR__ . '/sidebar.php'; ?>
    <div class="container col-md-8 mt-5">
        <h3>calases report</h3>
        <table class="table table-bordered mt-5" border="1">
            <tr>
                <th>id</th>
                <th>name</th>
                <th>level_id</th>
                <th>branch_id</th>
                <th>date</th>
            </tr>
            <?php
include 'conn.php';
$sql = "SELECT id,name,level_id,branch_id,date FROM `classes`";

$result = mysqli_query($conn, $sql);


$rows = mysqli_fetch_all($result, MYSQLI_ASSOC);
foreach ($rows as $row) {
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['name'] . "</td>";
    echo "<td>" . $row['level_id'] . "</td>";
    echo "<td>" . $row['branch_id'] . "</td>";
    echo "<td>" . $row['date'] . "</td>";
    echo "</tr>";
}       
  
mysqli_free_result($result);
mysqli_close($conn);
?>
        </table>
    </div>
</body>

</html>