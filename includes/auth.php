<?php
require_once __DIR__ . '/config.php';

function registerUser($name, $email, $password, $company = '', $phone = '') {
    $db = getDB();
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare("INSERT INTO users (name, email, password, company, phone) VALUES (?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$name, $email, $hash, $company, $phone]);
        return $db->lastInsertId();
    } catch (PDOException $e) {
        return false;
    }
}

function loginUser($email, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        return $user;
    }
    return false;
}

function logoutUser() {
    session_destroy();
    redirect('../index.php');
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
