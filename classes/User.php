<?php
require_once __DIR__ . '/FileManager.php';
class User {
    private $fileManager;
    public function __construct($usersFilePath) {
        $this->fileManager = new FileManager($usersFilePath);
    }
    public function authenticate(string $username, string $password): ?array {
        $users = $this->fileManager->read();
        foreach ($users as $u) {
            if (isset($u['username'], $u['password']) && $u['username'] === $username && $u['password'] === $password) {
                return $u;
            }
        }
        return null;
    }
}
?>