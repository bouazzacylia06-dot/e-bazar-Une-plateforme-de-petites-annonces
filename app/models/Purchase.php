<?php

class Purchase
{
    public static function create($adId, $buyerId, $delivery)
    {
        $pdo = Database::getConnection();

        $stmt = $pdo->prepare("
            INSERT INTO purchases (ad_id, buyer_id, delivery_method)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$adId, $buyerId, $delivery]);
    }

    public static function byBuyer($userId)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
	SELECT 
            p.id,
            p.status AS purchase_status,
            a.title
        FROM purchases p
        JOIN ads a ON p.ad_id = a.id
        WHERE p.buyer_id = ?
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public static function markReceived($id)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("UPDATE purchases SET status='received' WHERE id=?");
        $stmt->execute([$id]);
    }
}
