<?php
require_once __DIR__ . '/Database.php';

class User
{
    public static function create($email, $password)
    {
        $pdo = Database::getConnection();
        $hash = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $pdo->prepare(
            "INSERT INTO users (email, password_hash) VALUES (?, ?)"
        );

        return $stmt->execute([$email, $hash]);
    }

    public static function findByEmail($email)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

}
