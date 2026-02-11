<?php
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Admin.php';

class AdminController
{

    private static function requireAdmin()
    {
       if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
           http_response_code(403);
	   echo " hihi";
           exit('Access denied hihi');
       }
    }

    public static function dashboard()
    {	

	self::requireAdmin();

        require_once __DIR__ . '/../models/Admin.php';

        $users = Admin::users();
        $ads = Admin::ads();
        $categories = Admin::categories();

        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public static function deleteUser()
    {
        self::requireAdmin();
        Admin::deleteUser(intval($_GET['id']));
        header('Location: index.php?action=admin');
    }

    public static function deleteAd()
    {
        self::requireAdmin();
        Admin::deleteAd(intval($_GET['id']));
        header('Location: index.php?action=admin');
    }

    public static function addCategory()
    {
        self::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Admin::addCategory($_POST['name']);
            header('Location: index.php?action=admin');
        }
    }

    public static function renameCategory()
    {
        self::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Admin::renameCategory($_POST['id'], $_POST['name']);
            header('Location: index.php?action=admin');
        }
    }

}
