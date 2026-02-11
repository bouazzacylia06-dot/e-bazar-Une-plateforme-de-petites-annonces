<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $host = $_POST['host'];
    $dbname = $_POST['dbname'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        // Run SQL schema
        $sql = file_get_contents(__DIR__ . '/schema.sql');
        $pdo->exec($sql);

        // Create admin account
        $adminEmail = 'admin@gmail.com';
        $adminPassword = password_hash('admin123', PASSWORD_BCRYPT);

        $stmt = $pdo->prepare(
            "INSERT IGNORE INTO users (email, password, role)
             VALUES (?, ?, 'admin')"
        );
        $stmt->execute([$adminEmail, $adminPassword]);

        // Save database config
        $configContent = "<?php\nreturn " . var_export([
            'host' => $host,
            'dbname' => $dbname,
            'user' => $user,
            'pass' => $pass
        ], true) . ";\n";

        file_put_contents(__DIR__ . '/../config/Database.php', $configContent);

        echo "<h2>Installation successful</h2>";
        echo "<p>Admin login: admin@nour.local</p>";
        echo "<p>Password: admin123</p>";
        echo "<a href='../public/'>Go to application</a>";

        exit;

    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Install nour</title>
</head>
<body>

<h1>Application Installation</h1>

<?php if (!empty($error)) echo "<p style='color:red'>$error</p>"; ?>

<form method="post">
    <label>DB Host</label><br>
    <input type="text" name="host" value="127.0.0.1" required><br><br>

    <label>DB Name</label><br>
    <input type="text" name="dbname" required><br><br>

    <label>DB User</label><br>
    <input type="text" name="user" required><br><br>

    <label>DB Password</label><br>
    <input type="password" name="pass"><br><br>

    <button type="submit">Install</button>
</form>

</body>
</html>
