<?php
class Category {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT id, name FROM categories ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function exists(int $id): bool {
        $stmt = $this->conn->prepare("SELECT 1 FROM categories WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return (bool)$stmt->fetchColumn();
    }
}
