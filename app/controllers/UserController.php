<?php

require_once __DIR__ . '/../models/ad.php';
require_once __DIR__ . '/../models/Purchase.php';

class UserController
{
    private static function requireLogin()
    {
        if (!isset($_SESSION['user_id'])) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    public static function dashboard()
    {
	self::requireLogin();
       // AuthController::requireLogin();

        $myAds = Ad::byUser($_SESSION['user_id']);
        $soldAds = Ad::soldByUser($_SESSION['user_id']);
        $purchases = Purchase::byBuyer($_SESSION['user_id']);

        require __DIR__ . '/../views/user/dashboard.php';
    }
}
