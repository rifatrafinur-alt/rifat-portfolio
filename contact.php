<?php
require __DIR__ . "/lib.php";
header("Content-Type: application/json; charset=utf-8");
function out($a, $code = 200) { http_response_code($code); echo json_encode($a); exit; }
if ($_SERVER["REQUEST_METHOD"] !== "POST") out(["ok"=>false,"errors"=>["message"=>"Invalid request."]], 405);
if (!hash_equals($_SESSION["csrf"], $_POST["csrf"] ?? "")) out(["ok"=>false,"errors"=>["message"=>"Session expired. Reload the page."]], 403);
if (!empty($_POST["website"])) out(["ok"=>false,"errors"=>["message"=>"Spam detected."]], 400);
$n = trim($_POST["name"] ?? ""); $e = trim($_POST["email"] ?? ""); $s = trim($_POST["subject"] ?? ""); $m = trim($_POST["message"] ?? "");
$err = [];
if (mb_strlen($n) < 2 || mb_strlen($n) > 100) $err["name"] = "Please enter your name.";
if (!filter_var($e, FILTER_VALIDATE_EMAIL)) $err["email"] = "Enter a valid email address.";
if ($s === "" || mb_strlen($s) > 150) $err["subject"] = "Please enter a subject (max 150 characters).";
if (mb_strlen($m) < 10 || mb_strlen($m) > 3000) $err["message"] = "Message must be 10 to 3000 characters.";
if ($err) out(["ok"=>false,"errors"=>$err], 400);
try {
  db()->prepare("INSERT INTO messages (name,email,subject,message,created_at) VALUES (?,?,?,?,?)")->execute([$n,$e,$s,$m,date("Y-m-d H:i:s")]);
} catch (Throwable $x) { out(["ok"=>false,"errors"=>["message"=>"Server error. Please try again later."]], 500); }
out(["ok"=>true]);
