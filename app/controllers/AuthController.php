<?php
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    public static function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            if (strlen($password) < 6) {
                $error = "Password must be at least 6 characters";
            } elseif (User::findByEmail($email)) {
                $error = "Email already registered";
            } else {
                User::create($email, $password);
                header("Location: index.php?action=login");
                exit;
            }
        }

        require __DIR__ . '/../views/auth/register.php';
    }

    public static function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $user = User::findByEmail($email);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                echo "User role: " . $user['role'] . "<br>";
            	echo "Redirecting to: ";
		if ($user['role'] === 'admin') {
                	header("Location: index.php?action=admin");
            	} else {
			header("Location: index.php?action=home");
                }
		exit;
            } else {
                $error = "Invalid credentials";
            }
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    public static function logout()
    {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
