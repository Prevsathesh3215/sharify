<?php
session_start();
include("../config/db.php");

function loginAdmin($email, $password) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT id, username, email, password FROM admins WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_logged_in'] = true;
        return true;
    }
    
    return false;
}

function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: ../public/index.php');
        exit();
    }
}

function logoutAdmin() {
    session_destroy();
    header('Location: ../public/index.php');
    exit();
}
?>
