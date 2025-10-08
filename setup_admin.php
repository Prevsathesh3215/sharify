<?php
try {
    $pdo = new PDO("mysql:host=localhost;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE DATABASE IF NOT EXISTS social_share_test");
    $pdo->exec("USE social_share_test");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS social_shares (
            id INT AUTO_INCREMENT PRIMARY KEY,
            page_url VARCHAR(255) NOT NULL,
            platform VARCHAR(50) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    $hashedPassword = password_hash('password', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO admins (username, email, password) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE password = ?");
    $stmt->execute(['admin', 'admin@example.com', $hashedPassword, $hashedPassword]);
    
    
    echo "<h2>✅ Setup Complete!</h2>";
    echo "<p><strong>Database:</strong> social_share_test created</p>";
    echo "<p><strong>Tables:</strong> social_shares, admins created</p>";
    echo "<p><strong>Ready:</strong> Start sharing to see analytics!</p>";
    echo "<h3>Admin Login:</h3>";
    echo "<p><strong>URL:</strong> <a href='admin/dashboard.php'>admin/dashboard.php</a></p>";
    echo "<p><strong>Email:</strong> admin@example.com</p>";
    echo "<p><strong>Password:</strong> password</p>";
    echo "<hr>";
    echo "<p><a href='public/index.php'>→ Go to Main Website</a></p>";
    
} catch (PDOException $e) {
    echo "<h2>❌ Setup Failed</h2>";
    echo "<p><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p><strong>Solution:</strong> Make sure XAMPP MySQL is running and accessible.</p>";
}
?>
