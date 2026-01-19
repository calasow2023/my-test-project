<?php
session_start();
require_once 'conn.php';

$error = '';
// On first run, ensure `users` table exists and create default admin if empty
function ensure_users_table($conn) {
    $sql = "CREATE TABLE IF NOT EXISTS `users` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `username` VARCHAR(100) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    mysqli_query($conn, $sql);
    // insert default admin if table empty
    $res = mysqli_query($conn, "SELECT COUNT(*) as c FROM users");
    if ($res) {
        $row = mysqli_fetch_assoc($res);
        if ($row['c'] == 0) {
            $pass = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($stmt, 'ss', $u, $p);
            $u = 'admin'; $p = $pass;
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}

ensure_users_table($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Fadlan gali username iyo password';
    } else {
        $stmt = mysqli_prepare($conn, 'SELECT id, username, password FROM users WHERE username = ? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        if ($res && $row = mysqli_fetch_assoc($res)) {
            if (password_verify($password, $row['password'])) {
                // success
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                header('Location: index.php');
                exit;
            } else {
                $error = 'Username ama password khalad ah';
            }
        } else {
            $error = 'Username ama password khalad ah';
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <style>
    .login-box{max-width:420px;margin:80px auto;padding:24px;background:#fff;border-radius:8px}
    </style>
</head>
<body>
    <div class="container">
        <div class="login-box">
            <h3 class="mb-3">Login</h3>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="post" action="">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" required>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <button class="btn btn-primary" type="submit">Login</button>
                    <a href="index.php" class="btn btn-link">Cancel</a>
                </div>
            </form>
            <hr>
            <p class="text-muted small">Default admin: <strong>admin</strong> / <strong>admin123</strong></p>
        </div>
    </div>
</body>
</html>
