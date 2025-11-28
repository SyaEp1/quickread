<?php
session_start();

// 1. Database Connection Details
$host = 'localhost';
$db   = 'your_database_name';
$user = 'your_db_username';
$pass = 'your_db_password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Connect to Database
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// 2. Process Form Data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = $_POST['myusername'];
    $password = $_POST['mypassword'];

    // 3. Prepare Statement (Security measure against SQL Injection)
    $stmt = $pdo->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // 4. Verify Password
    // Note: This assumes you hashed passwords in the DB using password_hash()
    if ($user && password_verify($password, $user['password_hash'])) {
        // Login Success
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $user['username'];
        echo "Login Successful! Welcome " . htmlspecialchars($user['username']);
        // header("Location: dashboard.php"); // Redirect user to a dashboard
    } else {
        // Login Failed
        echo "Invalid username or password.";
    }
}
?>