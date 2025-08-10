<?php
class FileManager {
    private $path;
    public function __construct($path) {
        $this->path = $path;
        if (!file_exists($this->path)) {
            file_put_contents($this->path, json_encode([]));
        }
    }
    public function read(): array {
        if (!file_exists($this->path)) {
            file_put_contents($this->path, json_encode([]));
        }
        $json = file_get_contents($this->path);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }
    public function write(array $data): bool {
        return file_put_contents($this->path, json_encode($data, JSON_PRETTY_PRINT)) !== false;
    }
}
?>