<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';

SessionManager::start();
if (!SessionManager::isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];
Student::delete($id);
header('Location: dashboard.php');
exit;
?>
