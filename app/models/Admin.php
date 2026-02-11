<?php

class Admin
{
    public static function users()
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id, email FROM users WHERE role='user'")->fetchAll();
    }

    public static function ads()
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT id, title FROM ads")->fetchAll();
    }

    public static function categories()
    {
        $pdo = Database::getConnection();
        return $pdo->query("SELECT * FROM categories")->fetchAll();
    }

    public static function deleteUser($id)
    {
        $pdo = Database::getConnection();

	$stmt = $pdo->prepare("
            DELETE p FROM photos p
            JOIN ads a ON p.ad_id = a.id
            WHERE a.user_id = ?
        ");
        $stmt->execute([$id]);

        $stmt = $pdo->prepare("DELETE FROM purchases WHERE buyer_id = ?");
        $stmt->execute([$id]);

        $stmt = $pdo->prepare("DELETE FROM ads WHERE user_id = ?");
        $stmt->execute([$id]);

        // now we delete the user
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

    }

    public static function deleteAd($id)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("DELETE FROM ads WHERE id=?");
        $stmt->execute([$id]);
    }

    public static function addCategory($name)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->execute([$name]);
    }

    public static function renameCategory($id, $name)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE categories SET name=? WHERE id=?");
        $stmt->execute([$name, $id]);
    }
}
