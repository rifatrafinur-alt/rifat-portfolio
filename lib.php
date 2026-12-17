<?php
session_start();
$config = require __DIR__ . "/config.php";
if (empty($_SESSION["csrf"])) $_SESSION["csrf"] = bin2hex(random_bytes(16));
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, "UTF-8"); }
function db() {
  global $config; $c = $config["db"];
  $pdo = new PDO($c["dsn"], $c["user"], $c["pass"], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
  $id = $pdo->getAttribute(PDO::ATTR_DRIVER_NAME) === "mysql" ? "INT AUTO_INCREMENT PRIMARY KEY" : "INTEGER PRIMARY KEY AUTOINCREMENT";
  $pdo->exec("CREATE TABLE IF NOT EXISTS messages (id $id, name VARCHAR(100), email VARCHAR(190), subject VARCHAR(150), message TEXT, created_at VARCHAR(25))");
  return $pdo;
}
