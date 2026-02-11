<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Ads Platform</title>
    <!-- Optional: include Bootstrap for styling -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

<header class="p-3 bg-light mb-4">
    <div class="container d-flex justify-content-between align-items-center">

<?php
// Ne pas afficher le bouton Back sur la page d'accueil
$isHomePage = !isset($_GET['action']) || $_GET['action'] === 'home' || $_GET['action']==='admin' || $_GET['action'] === '';

if (!$isHomePage):
?>
    <a href="javascript:history.back()" style="display: inline-block; margin: 20px 0; padding: 12px 24px; background: #6c757d; color: white; text-decoration: none; border-radius: 8px; font-weight: 600; transition: background 0.3s;" onmouseover="this.style.background='#5a6268'" onmouseout="this.style.background='#6c757d'">
        ← Back
    </a>
<?php endif; ?>

        <h1><a href="index.php" class="text-decoration-none text-dark">My Ads Platform</a></h1>


        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
		<?php if (isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'): ?>
        		<a href="index.php?action=create_ad" style="padding: 10px 20px; background: #28a745; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; transition: background 0.3s; margin-right: 10px;" onmouseover="this.style.background='#218838'" onmouseout="this.style.background='#28a745'">
            			➕ Post Ad
        		</a>
	                <a href="index.php?action=dashboard" class="btn btn-primary me-2">Dashboard</a>
       		<?php endif; ?>
	         <a href="index.php?action=logout" class="btn btn-secondary">Logout</a>
            <?php else: ?>
                <a href="index.php?action=login" class="btn btn-primary me-2">Login</a>
                <a href="index.php?action=register" class="btn btn-secondary">Register</a>
            <?php endif; ?>
        </nav>

    </div>
</header>
