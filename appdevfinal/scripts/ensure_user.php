<?php
// Simple script to ensure default user exists. Reads DB config from .env in project root.
$envFile = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
if (!is_file($envFile)) {
    echo "Cannot find .env\n";
    exit(1);
}
$env = file_get_contents($envFile);
function getEnvVal($env, $key) {
    if (preg_match('/^' . preg_quote($key, '/') . '\s*=\s*(.*)$/mi', $env, $m)) {
        return trim($m[1]);
    }
    return null;
}
$host = getEnvVal($env, 'database.default.hostname') ?: 'localhost';
$db   = getEnvVal($env, 'database.default.database') ?: 'ghostlan_db';
$user = getEnvVal($env, 'database.default.username') ?: 'root';
$pass = getEnvVal($env, 'database.default.password') ?: '';

$mysqli = new mysqli($host, $user, $pass, $db);
if ($mysqli->connect_errno) {
    echo "DB connection failed: " . $mysqli->connect_error . "\n";
    exit(1);
}

// Check if users table exists
$res = $mysqli->query("SHOW TABLES LIKE 'users'");
if (!$res || $res->num_rows === 0) {
    echo "'users' table not found — creating...\n";
    $create = "CREATE TABLE `users` (
        `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
        `username` VARCHAR(100) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        `created_at` DATETIME NULL,
        `updated_at` DATETIME NULL,
        CONSTRAINT `pk_users` PRIMARY KEY(`id`)
    ) DEFAULT CHARACTER SET = utf8mb4 COLLATE = utf8mb4_general_ci";
    if (!$mysqli->query($create)) {
        echo "Failed to create users table: " . $mysqli->error . "\n";
        exit(1);
    }
    echo "Created 'users' table.\n";
}

// Ensure default user exists
$username = 'user';
$check = $mysqli->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
$check->bind_param('s', $username);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    echo "Default user already exists.\n";
    exit(0);
}

$pw = password_hash('user', PASSWORD_DEFAULT);
$ins = $mysqli->prepare('INSERT INTO users (username,password,created_at) VALUES (?, ?, NOW())');
$ins->bind_param('ss', $username, $pw);
if ($ins->execute()) {
    echo "Inserted default user 'user' with password 'user'.\n";
} else {
    echo "Failed to insert default user: " . $mysqli->error . "\n";
}
