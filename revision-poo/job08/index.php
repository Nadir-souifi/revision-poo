<?php
declare(strict_types=1);

require __DIR__ . '/Product.php';

function format_price(int $cents): string {
    return number_format($cents / 100, 2, ',', ' ') . ' €';
}
function format_date(DateTime $dt): string {
    return $dt->format('d/m/Y H:i');
}

// Connexion PDO
$pdo = new PDO('mysql:host=localhost;dbname=draft-shop;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
Product::setConnection($pdo);

// On appelle findAll() depuis une instance “coquille”
$tmp = new Product(0,'',[],0,'',0,new DateTime(),new DateTime(),0);
$products = $tmp->findAll();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Liste des produits (<?= count($products) ?>)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{--bg:#0f172a;--card:#111827;--muted:#9ca3af;--text:#e5e7eb;--accent:#60a5fa;}
    *{box-sizing:border-box}
    body{margin:0;padding:24px;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial;
         background:linear-gradient(180deg,#0b1220,#0e1325);color:var(--text)}
    .wrap{max-width:1200px;margin:0 auto}
    .card{background:linear-gradient(180deg,#0b1220 0%, #0f172a 100%);border:1px solid #1f2937;
          border-radius:16px;padding:24px;box-shadow:0 8px 30px rgba(0,0,0,.25)}
    h1{margin:0 0 8px;font-size:28px;letter-spacing:.2px}
    .muted{color:var(--muted);font-size:14px;margin:0 0 16px}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:18px;margin-top:16px}
    .p-card{background:var(--card);border:1px solid #1f2937;border-radius:12px;overflow:hidden;
            display:flex;flex-direction:column;transition:transform .18s ease, box-shadow .18s ease}
    .p-card:hover{transform:translateY(-2px);box-shadow:0 14px 26px rgba(0,0,0,.45)}
    .thumb{width:100%;aspect-ratio:16/9;object-fit:cover;background:#0a0f1f;
    }

    .p-body{
      padding:12px;
      display:flex;
      flex-direction:column;
      gap:10px;
    }

    .title{
      margin:0;
      font-size:16px;
      line-height:1.35;
      font-weight:700;
    }

    .row{
      display:flex;
      gap:8px;
      flex-wrap:wrap;
      align-items:center;
      color:var(--muted);
      font-size:12.5px;
    }

    .pill{
      display:inline-block;
      padding:6px 10px;
      border-radius:999px;
      background:#0b1220;
      border:1px solid #1f2937;
    }

    a.btn{display:inline-block;margin-top:4px;padding:10px 12px;border-radius:10px;border:1px solid #1f2937;
          text-decoration:none;color:var(--text);background:#0b1220;font-weight:700}
    a.btn:hover{background:#1f2937}
    .empty{border:1px dashed #1f2937;border-radius:12px;padding:18px;text-align:center;color:var(--muted)}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1>Tous les produits</h1>
      <p class="muted">Total : <?= count($products) ?></p>

      <?php if (empty($products)): ?>
        <div class="empty">Aucun produit en base.</div>
      <?php else: ?>
        <div class="grid">
          <?php foreach ($products as $p): ?>
            <?php
              $name   = htmlspecialchars($p->getName(), ENT_QUOTES, 'UTF-8');
              $price  = format_price($p->getPrice());
              $stock  = $p->getQuantity();
              $catId  = $p->getCategoryId();
              $photos = $p->getPhotos();
              $thumb  = '';
              if (!empty($photos) && is_string($photos[0])) {
                  $thumb = htmlspecialchars($photos[0], ENT_QUOTES, 'UTF-8');
              }
            ?>
            <article class="p-card">
              <?php if ($thumb): ?>
                <img class="thumb" src="<?= $thumb ?>" alt="Photo de <?= $name ?>">
              <?php else: ?>
                <div class="thumb"></div>
              <?php endif; ?>
              <div class="p-body">
                <h3 class="title"><?= $name ?></h3>
                <div class="row">
                  <span class="pill"><?= $price ?></span>
                  <span class="pill">Stock: <?= $stock ?></span>
                  <span class="pill">#<?= $p->getId(); ?></span>
                  <span class="pill">Cat: #<?= $catId ?></span>
                </div>
                <a class="btn" href="product.php?id=<?= $p->getId(); ?>">Voir le produit</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
