<?php
session_start();
include "config/db.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $login_id = $_POST['login_id'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Prepared statement untuk elak SQL injection
    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE login_id=? AND role=? LIMIT 1");
    $stmt->bind_param("ss", $login_id, $role);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        // Semak password hashed
        if(password_verify($password, $user['password'])){
            // Set session
            session_regenerate_id(true);
            $_SESSION['id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['login_id'] = $login_id;

            // Redirect ikut role
            if($user['role'] == 'admin') header("Location: dashboard_admin.php");
            else header("Location: dashboard_user.php");
            exit;
        } else {
            header("Location: login.php?error=Invalid credentials");
            exit;
        }
    } else {
        header("Location: login.php?error=User not found");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>