<?php
require_once __DIR__ . '/db.php';

$pdo = db();

$pdo->exec("CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,     -- en clair pour la version vulnérable   -- pour la version sécurisée
  role VARCHAR(20) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$pdo->exec("CREATE TABLE IF NOT EXISTS comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  message TEXT,
  created_at DATETIME
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Seed demo users (upsert simple)
$users = [
    ['admin','admin123','admin'],
    ['alice','alice123','user'],
    ['bob','bob123','user'],
];

$stmtSel = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmtIns = $pdo->prepare("INSERT INTO users(username,password,role) VALUES (?,?,?)");

foreach ($users as $u) {
    [$username,$plain,$role] = $u;
    $stmtSel->execute([$username]);
    if (!$stmtSel->fetch()) {
     
        $stmtIns->execute([$username, $plain, $role]);
    }
}

echo "Tables prêtes et comptes de démo disponibles.\n";
