<?php
require_once __DIR__ . '/Database.php';

class Ad
{
    public static function create($data)
    {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            INSERT INTO ads (user_id, category_id, title, description, price, delivery)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $data['user_id'],
            $data['category_id'],
            $data['title'],
            $data['description'],
            $data['price'],
            $data['delivery']
        ]);

        return $pdo->lastInsertId();
    }

    public static function addPhoto($adId, $filename)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            "INSERT INTO photos (ad_id, filename) VALUES (?, ?)"
        );
        $stmt->execute([$adId, $filename]);
    }

public static function byCategory($categoryId)
// $limit = 10, $offset = 0)
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("
        SELECT a.*, 
               (SELECT filename FROM photos p WHERE p.ad_id = a.id LIMIT 1) AS thumbnail
        FROM ads a
        WHERE a.category_id = ?
          AND a.status = 'available'
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$categoryId]);
    return $stmt->fetchAll();
}

public static function find($id)
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT * FROM ads WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

public static function photos($adId)
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT * FROM photos WHERE ad_id = ?");
    $stmt->execute([$adId]);
    return $stmt->fetchAll();
}

public static function markSold($adId)
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("UPDATE ads SET status='sold' WHERE id=?");
    $stmt->execute([$adId]);
}

public static function byUser($userId)
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT * FROM ads WHERE user_id=? AND status='available'");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

public static function soldByUser($userId)
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("SELECT * FROM ads WHERE user_id=? AND status='sold'");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}


public static function latest($limit = 4)
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("
        SELECT a.*,
               (SELECT filename FROM photos p WHERE p.ad_id = a.id LIMIT 1) AS thumbnail
        FROM ads a
        WHERE a.status = 'available'
        ORDER BY a.created_at DESC
        LIMIT ?
    ");
    $stmt->bindValue(1, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

public static function deleteByOwner($adId, $userId)
{
    $pdo = Database::getConnection();
    $stmt = $pdo->prepare("
        DELETE FROM ads
        WHERE id = ?
          AND user_id = ?
          AND status = 'available'
    ");
    return $stmt->execute([$adId, $userId]);
}

}
