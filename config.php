<?php
// Edit your personal info here. Leave "" to hide an item.
return [
  "site" => [
    "name" => "Rifat Nur Rafi", "logo" => "RNR", "site_url" => "",
    "title" => "Rifat Nur Rafi | Graphic Designer & Meta Ads Specialist",
    "description" => "Portfolio of Rifat Nur Rafi: graphic design, Meta Ads, data analysis, web design and development.",
    "email" => "", "phone" => "", "whatsapp" => "",
    "socials" => ["Facebook"=>"","Instagram"=>"","LinkedIn"=>"","GitHub"=>"","Dribbble"=>"","Behance"=>""],
  ],
  // Contact messages database. Default: SQLite file (no setup needed).
  // MySQL example: "dsn"=>"mysql:host=localhost;dbname=NAME;charset=utf8mb4", "user"=>"USER", "pass"=>"PASSWORD"
  "db" => ["dsn" => "sqlite:" . __DIR__ . "/data/messages.sqlite", "user" => "", "pass" => ""],
  // Password to read messages at /admin.php. Empty = admin page disabled.
  "admin_password" => "",
];
