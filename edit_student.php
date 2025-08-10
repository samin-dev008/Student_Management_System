<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';
SessionManager::requireAuth();
$studentModel = new Student(__DIR__ . '/students.json');
$id = $_GET['id'] ?? null;
$student = $studentModel->getById($id);
if (!$student) { echo 'Student not found. <a href="dashboard.php">Back</a>'; exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');
    if ($name === '') $errors[] = 'Name required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if ($age !== '' && !is_numeric($age)) $errors[] = 'Age must be a number.';
    if (empty($errors)) {
        $studentModel->edit($id, $name, $age, $email, $course);
        header('Location: dashboard.php');
        exit;
    }
}
?><!doctype html><html><head><meta charset="utf-8"><title>Edit Student</title></head><body>
<h2>Edit Student</h2>
<p><a href="dashboard.php">Back to Dashboard</a></p>
<?php if($errors): foreach($errors as $e): ?><p style="color:red;"><?php echo htmlspecialchars($e); ?></p><?php endforeach; endif; ?>
<form method="post">
<label>ID: <input type="text" name="id" readonly value="<?php echo htmlspecialchars($student['id']); ?>"></label><br><br>
<label>Name: <input type="text" name="name" required value="<?php echo htmlspecialchars($student['name']); ?>"></label><br><br>
<label>Age: <input type="number" name="age" value="<?php echo htmlspecialchars($student['age']); ?>"></label><br><br>
<label>Email: <input type="email" name="email" required value="<?php echo htmlspecialchars($student['email']); ?>"></label><br><br>
<label>Course: <input type="text" name="course" value="<?php echo htmlspecialchars($student['course']); ?>"></label><br><br>
<button type="submit">Update</button>
</form>
</body></html>
