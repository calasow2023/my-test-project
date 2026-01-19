<?php
session_start();
// Simple auth include: put at top of pages that require login
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>