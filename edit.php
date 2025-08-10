<?php
require_once __DIR__ . '/classes/SessionManager.php';
require_once __DIR__ . '/classes/Student.php';

SessionManager::start();
if (!SessionManager::isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$id = $_GET['id'];
$student = Student::get($id);

if (!$student) {
    echo "Student not found.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Student::update($id, [
        'name' => $_POST['name'],
        'age' => $_POST['age'],
        'email' => $_POST['email'],
        'course' => $_POST['course']
    ]);
    header('Location: dashboard.php');
    exit;
}
?>
<form method="POST">
    <input type="text" name="name" value="<?php echo $student['name']; ?>" required><br>
    <input type="number" name="age" value="<?php echo $student['age']; ?>" required><br>
    <input type="email" name="email" value="<?php echo $student['email']; ?>" required><br>
    <input type="text" name="course" value="<?php echo $student['course']; ?>" required><br>
    <button type="submit">Update</button>
</form>
