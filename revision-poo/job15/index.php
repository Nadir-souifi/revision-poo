<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Abstract\AbstractProduct;
use App\Electronic;

if (!class_exists('\App\\Abstract\\AbstractProduct')) {
    require_once __DIR__ . '/src/Abstract/AbstractProduct.php';
}

$pdo = new PDO('sqlite::memory:');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
AbstractProduct::setPdo($pdo);

// test rapide d'autoload
$e = new Electronic(0, 'Test', [], 100, 'desc', 5, new \DateTime(), new \DateTime(), 1, 'Brand', 12);

header('Content-Type: text/html; charset=UTF-8');
$name  = htmlspecialchars($e->getName(), ENT_QUOTES, 'UTF-8');
$brand = htmlspecialchars($e->getBrand(), ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Produit</title>
<style>
  :root{--bg:#0f172a;--card:#111827;--muted:#9ca3af;--text:#e5e7eb;--accent:#60a5fa;}
  *{box-sizing:border-box}
  body{margin:0;padding:40px;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;
       background:linear-gradient(180deg,#0b1220,#0e1325);color:var(--text)}
  .card{max-width:520px;background:linear-gradient(180deg,#0b1220 0%, #0f172a 100%);
        border:1px solid #1f2937;border-radius:16px;box-shadow:0 8px 30px rgba(0,0,0,.25);padding:24px;}
  .title{font-size:20px;margin:0 0 12px;}
  .row{display:flex;justify-content:space-between;padding:10px 0;border-bottom:1px solid #1f2937;}
  .row:last-child{border-bottom:none;}
  .label{color:var(--muted)}
</style>
</head>
<body>
  <div class="card">
    <h1 class="title">Détails du produit</h1>
    <div class="row"><div class="label">Nom</div><div><?= $name ?></div></div>
    <div class="row"><div class="label">Marque</div><div><?= $brand ?></div></div>
  </div>
</body>
</html>
