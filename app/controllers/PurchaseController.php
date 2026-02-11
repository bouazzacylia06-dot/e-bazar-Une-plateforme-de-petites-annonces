<?php

require_once __DIR__ . '/../models/Purchase.php';
require_once __DIR__ . '/../models/ad.php';

class PurchaseController
{

    private static function requireLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    public static function buy()
    {
	self::requirelogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	    $adId = intval($_POST['ad_id']);
            $buyerId = $_SESSION['user_id'];
            $delivery = $_POST['delivery'];	
    
            Purchase::create($adId, $buyerId, $delivery);
            Ad::markSold($adId);

            header('Location: index.php?action=dashboard');
            exit;
        }
    }

    public static function received()
    {
	self::requirelogin();
        Purchase::markReceived($_GET['id']);
        header('Location: index.php?action=dashboard');
    }
}
