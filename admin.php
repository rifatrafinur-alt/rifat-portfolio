<?php
require __DIR__ . "/lib.php";
$pw = $config["admin_password"];
if ($pw === "") { http_response_code(404); exit("Admin is disabled. Set admin_password in config.php."); }
if (isset($_POST["pw"]) && hash_equals($pw, $_POST["pw"])) $_SESSION["admin"] = true;
if (isset($_GET["logout"])) { unset($_SESSION["admin"]); header("Location: admin.php"); exit; }
?><!DOCTYPE html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Messages</title>
<body style="font:16px system-ui;max-width:800px;margin:30px auto;padding:0 16px">
<?php if (empty($_SESSION["admin"])): ?>
<form method="post"><h2>Admin login</h2><input type="password" name="pw" placeholder="Password" required> <button>Login</button></form>
<?php else: ?><h2>Messages</h2><p><a href="?logout=1">Logout</a></p>
<?php foreach (db()->query("SELECT * FROM messages ORDER BY id DESC") as $r): ?>
<div style="border:1px solid #ccc;border-radius:8px;padding:12px;margin:10px 0"><b><?= h($r["subject"]) ?></b><br>
<?= h($r["name"]) ?> &lt;<?= h($r["email"]) ?>&gt; &middot; <?= h($r["created_at"]) ?><p style="white-space:pre-wrap"><?= h($r["message"]) ?></p></div>
<?php endforeach; endif; ?></body>
