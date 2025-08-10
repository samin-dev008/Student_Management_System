<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';
SessionManager::requireAuth();
$studentModel = new Student(__DIR__ . '/students.json');
$id = $_GET['id'] ?? null;
if ($id) {
    $studentModel->delete($id);
}
header('Location: dashboard.php');
exit;
?>