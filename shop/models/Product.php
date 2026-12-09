<?php
class Product {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(?int $categoryId = null): array {
        $sql = "SELECT
                    p.id,
                    p.name,
                    p.price,
                    p.quantity,
                    p.category_id,
                    c.name AS category_name
                FROM products AS p
                INNER JOIN categories AS c ON c.id = p.category_id";

        if ($categoryId !== null) {
            $sql .= " WHERE p.category_id = :category_id";
        }

        $sql .= " ORDER BY p.id ASC";

        $stmt = $this->conn->prepare($sql);

        if ($categoryId !== null) {
            $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function add(string $name, float $price, int $quantity, int $categoryId): bool {
        $sql = "INSERT INTO products (name, price, quantity, category_id)
                VALUES (:name, :price, :quantity, :category_id)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':name' => $name,
            ':price' => $price,
            ':quantity' => $quantity,
            ':category_id' => $categoryId
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
