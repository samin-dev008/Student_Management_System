<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';
SessionManager::requireAuth();
$studentModel = new Student(__DIR__ . '/students.json');
$id = $_GET['id'] ?? null;
$student = $studentModel->getById($id);
if (!$student) {
    echo 'Student not found. <a href="dashboard.php">Back</a>';
    exit;
}
?><!doctype html><html><head><meta charset="utf-8"><title>View Student</title></head><body>
<h2>View Student</h2>
<p><a href="dashboard.php">Back to Dashboard</a></p>
<ul>
<li><strong>ID:</strong> <?php echo htmlspecialchars($student['id']); ?></li>
<li><strong>Name:</strong> <?php echo htmlspecialchars($student['name']); ?></li>
<li><strong>Age:</strong> <?php echo htmlspecialchars($student['age']); ?></li>
<li><strong>Email:</strong> <?php echo htmlspecialchars($student['email']); ?></li>
<li><strong>Course:</strong> <?php echo htmlspecialchars($student['course']); ?></li>
</ul>
</body></html>