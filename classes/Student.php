<?php
require_once __DIR__ . '/FileManager.php';
class Student {
    private $file;
    public function __construct($filePath) {
        $this->file = new FileManager($filePath);
    }
    private function readData(): array {
        return $this->file->read();
    }
    private function saveData(array $data): bool {
        return $this->file->write($data);
    }
    public function getAll(): array {
        return $this->readData();
    }
    // Check if ID exists
    private function idExists(string $id): bool {
        foreach ($this->readData() as $s) {
            if (isset($s['id']) && $s['id'] === $id) {
                return true;
            }
        }
        return false;
    }
    public function add(string $id, string $name, $age, string $email, string $course): bool {
        if ($this->idExists($id)) return false;
        $students = $this->readData();
        $students[] = ['id' => $id, 'name'=>$name, 'age' => $age, 'email'=>$email, 'course'=>$course];
        return $this->saveData($students);
    }
    public function edit(string $id, string $name, $age, string $email, string $course): bool {
        $students = $this->readData();
        $found = false;
        foreach ($students as &$s) {
            if (isset($s['id']) && $s['id'] === $id) {
                $s['name'] = $name;
                $s['age'] = $age;
                $s['email'] = $email;
                $s['course'] = $course;
                $found = true;
                break;
            }
        }
        if (!$found) return false;
        return $this->saveData($students);
    }
    public function delete(string $id): bool {
        $students = $this->readData();
        $new = [];
        $found = false;
        foreach ($students as $s) {
            if (isset($s['id']) && $s['id'] === $id) { $found = true; continue; }
            $new[] = $s;
        }
        if (!$found) return false;
        return $this->saveData(array_values($new));
    }
    public function getById(string $id): ?array {
        $students = $this->readData();
        foreach ($students as $s) {
            if (isset($s['id']) && $s['id'] === $id) return $s;
        }
        return null;
    }
}
?>
