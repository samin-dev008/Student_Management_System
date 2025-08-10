<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';
SessionManager::requireAuth();
$current = SessionManager::currentUser();
$studentModel = new Student(__DIR__ . '/students.json');
$students = $studentModel->getAll();
?><!doctype html>
<html><head><meta charset="utf-8"><title>Dashboard</title></head><body>
<h2>Welcome, <?php echo htmlspecialchars($current); ?></h2>
<p><a href="add_student.php">Add Student</a> | <a href="logout.php">Logout</a></p>
<?php if(empty($students)): ?>
<p>No students found.</p>
<?php else: ?>
<table border="1" cellpadding="6" cellspacing="0">
<tr><th>ID</th><th>Name</th><th>Age</th><th>Email</th><th>Course</th><th>Actions</th></tr>
<?php foreach($students as $s): ?>
<tr>
<td><?php echo htmlspecialchars($s['id']); ?></td>
<td><?php echo htmlspecialchars($s['name']); ?></td>
<td><?php echo htmlspecialchars($s['age']); ?></td>
<td><?php echo htmlspecialchars($s['email']); ?></td>
<td><?php echo htmlspecialchars($s['course']); ?></td>
<td>
<a href="view_student.php?id=<?php echo urlencode($s['id']); ?>">View</a> |
<a href="edit_student.php?id=<?php echo urlencode($s['id']); ?>">Edit</a> |
<a href="delete_student.php?id=<?php echo urlencode($s['id']); ?>" onclick="return confirm('Delete this student?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>
</body></html>