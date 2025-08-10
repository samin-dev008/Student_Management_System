<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';
SessionManager::requireAuth();
$studentModel = new Student(__DIR__ . '/students.json');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $age = trim($_POST['age'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $course = trim($_POST['course'] ?? '');

    if ($id === '') $errors[] = 'ID is required.';
    else if ($studentModel->getById($id)) $errors[] = 'ID already exists.';
    if ($name === '') $errors[] = 'Name required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if ($age !== '' && !is_numeric($age)) $errors[] = 'Age must be a number.';

    if (empty($errors)) {
        $studentModel->add($id, $name, $age, $email, $course);
        header('Location: dashboard.php');
        exit;
    }
}
?><!doctype html><html><head><meta charset="utf-8"><title>Add Student</title></head><body>
<h2>Add Student</h2>
<p><a href="dashboard.php">Back to Dashboard</a></p>
<?php if($errors): foreach($errors as $e): ?><p style="color:red;"><?php echo htmlspecialchars($e); ?></p><?php endforeach; endif; ?>
<form method="post">
<label>ID: <input type="text" name="id" required value="<?php echo htmlspecialchars($id ?? ''); ?>"></label><br><br>
<label>Name: <input type="text" name="name" required value="<?php echo htmlspecialchars($name ?? ''); ?>"></label><br><br>
<label>Age: <input type="number" name="age" value="<?php echo htmlspecialchars($age ?? ''); ?>"></label><br><br>
<label>Email: <input type="email" name="email" required value="<?php echo htmlspecialchars($email ?? ''); ?>"></label><br><br>
<label>Course: <input type="text" name="course" value="<?php echo htmlspecialchars($course ?? ''); ?>"></label><br><br>
<button type="submit">Add</button>
</form>
</body></html>
