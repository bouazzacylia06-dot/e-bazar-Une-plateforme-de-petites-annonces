<?php
require_once __DIR__ . '/Database.php';

class Category
{
    public static function all()
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("
            SELECT c.*, COUNT(a.id) AS ad_count
            FROM categories c
            LEFT JOIN ads a 
              ON a.category_id = c.id AND a.status = 'available'
            GROUP BY c.id
        ");
        return $stmt->fetchAll();
    }

    public static function create($name)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        return $stmt->execute([$name]);
    }

    public static function rename($id, $name)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
        return $stmt->execute([$name, $id]);
    }

    public static function delete($id)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
