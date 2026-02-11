<?php

session_start();

//echo '<pre>';
//var_dump($_SESSION);
//echo '</pre>';

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../app/helpers/auth.php';
require_once __DIR__ . '/../app/models/Database.php';
require_once __DIR__ . '/../app/models/Category.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/ad.php';
require_once __DIR__ . '/../app/controllers/AdController.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';

$action = $_GET['action'] ?? 'home';

// Routes publiques (accessibles sans connexion)
switch ($action) {
    
    // === HOME ===
    case 'home':
        $categories = Category::all();
	$latestAds = Ad::latest(4);       
 	require __DIR__ . '/../app/views/home/index.php';
        break;

    // === AUTHENTIFICATION ===
    case 'login':
        AuthController::login();
        break;

    case 'register':
        AuthController::register();
        break;

    case 'logout':
        session_destroy();
        header('Location: index.php');
        exit;

    // === ANNONCES (public) ===
    case 'list_ads':
        AdController::list();
        break;

    case 'show_ad':
        AdController::show();
        break;

    case 'delete_my_ad':
    	AdController::delete();
    break;

    // === ROUTES PROTÉGÉES (nécessitent connexion) ===
    case 'create_ad':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        // Vérifier que ce n'est pas un admin
        if (isset($_SESSION['role']) && $_SESSION['role']=== 'admin') {
            header('Location: index.php?action=dashboard');
            exit;
        }
        AdController::create();
        break;

    case 'buy':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adId = intval($_POST['ad_id']);
            $delivery = $_POST['delivery'];
            $buyerId = $_SESSION['user_id'];
            
            // Créer l'achat
            $pdo = Database::getConnection();
            $stmt = $pdo->prepare("
                INSERT INTO purchases (ad_id, buyer_id, delivery_method, status)
                VALUES (?, ?, ?, 'pending')
            ");
            $stmt->execute([$adId, $buyerId, $delivery]);
            
            // Mettre à jour le statut de l'annonce
            $stmt = $pdo->prepare("UPDATE ads SET status = 'sold' WHERE id = ?");
            $stmt->execute([$adId]);
            
            header('Location: index.php?action=dashboard');
            exit;
        }
        break;

    case 'received':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        
        $purchaseId = intval($_GET['id']);
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare("
            UPDATE purchases 
            SET status = 'received' 
            WHERE id = ? AND buyer_id = ?
        ");
        $stmt->execute([$purchaseId, $_SESSION['user_id']]);
        
        header('Location: index.php?action=dashboard');
        exit;

    case 'dashboard':
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }
        
        // Rediriger les admins vers leur dashboard
        if (isset($_SESSION['role']) && $_SESSION['role']==='admin') {  
	    header('Location: index.php?action=admin');
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        $pdo = Database::getConnection();
        
        // Mes annonces en vente
        $stmt = $pdo->prepare("SELECT * FROM ads WHERE user_id = ? AND status = 'available'");
        $stmt->execute([$userId]);
        $myAds = $stmt->fetchAll();
        
        // Mes annonces vendues
        $stmt = $pdo->prepare("SELECT * FROM ads WHERE user_id = ? AND status = 'sold'");
        $stmt->execute([$userId]);
        $soldAds = $stmt->fetchAll();
        
        // Mes achats
        $stmt = $pdo->prepare("
            SELECT p.*, a.title, a.id as ad_id
            FROM purchases p
            JOIN ads a ON p.ad_id = a.id
            WHERE p.buyer_id = ?
            ORDER BY p.created_at DESC
        ");
        $stmt->execute([$userId]);
        $purchases = $stmt->fetchAll();
        
        require __DIR__ . '/../app/views/user/dashboard.php';
        break;

    // === ADMIN ROUTES ===
    case 'admin':
    	require_once __DIR__ . '/../app/controllers/AdminController.php';
    	AdminController::dashboard();
    	break;

    case 'delete_user':
    	require_once __DIR__ . '/../app/controllers/AdminController.php';
    	AdminController::deleteUser();
    	break;

    case 'delete_ad':
    	require_once __DIR__ . '/../app/controllers/AdminController.php';
    	AdminController::deleteAd();
    	break;

    case 'add_category':
    	require_once __DIR__ . '/../app/controllers/AdminController.php';
    	AdminController::addCategory();
    	break;

    case 'rename_category':
    	require_once __DIR__ . '/../app/controllers/AdminController.php';
    	AdminController::renameCategory();
    	break;

    default:
        header('Location: index.php?action=home');
       	exit;
}
