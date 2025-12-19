<?php
declare(strict_types=1);

require __DIR__ . '/Product.php';
require __DIR__ . '/Category.php';

function format_price(int $cents): string {
    return number_format($cents / 100, 2, ',', ' ') . ' €';
}
function format_date(DateTime $dt): string {
    return $dt->format('d/m/Y H:i');
}

// Connexion
$pdo = new PDO('mysql:host=localhost;dbname=draft-shop;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Donner la connexion aux classes (nécessaire pour getProducts())
Product::setConnection($pdo);
Category::setConnection($pdo);

// Choisir la catégorie (?cid=...), sinon on prend la première
$cid = isset($_GET['cid']) ? (int)$_GET['cid'] : 0;

$data = false;
if ($cid > 0) {
    $stmt = $pdo->prepare('SELECT * FROM category WHERE id = :id');
    $stmt->execute([':id' => $cid]);
    $data = $stmt->fetch(PDO::FETCH_ASSOC);
}
if ($data === false) {
    $data = $pdo->query('SELECT * FROM category ORDER BY id LIMIT 1')->fetch(PDO::FETCH_ASSOC);
    if (!$data) {
        http_response_code(404);
        echo "<!doctype html><meta charset='utf-8'><body style='font-family:system-ui;padding:24px;color:#e11d48'>
                <h1>Aucune catégorie en base</h1>
                <p>Insère des lignes dans <code>category</code> et <code>product</code>.</p>
              </body>";
        exit;
    }
}

$category = new Category(
    (int)$data['id'],
    (string)($data['name'] ?? ''),
    (string)($data['description'] ?? ''),
    new DateTime($data['createdAt'] ?? $data['created_at'] ?? 'now'),
    new DateTime($data['updatedAt'] ?? $data['updated_at'] ?? 'now')
);

// Récup produits liés (Job 06)
$products = $category->getProducts();

// Sécurisation affichage
$nameC = htmlspecialchars($category->getName(), ENT_QUOTES, 'UTF-8');
$descC = htmlspecialchars($category->getDescription(), ENT_QUOTES, 'UTF-8');
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Catégorie — <?= $nameC ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{--bg:#0f172a;--card:#111827;--muted:#9ca3af;--text:#e5e7eb;--accent:#60a5fa;}
    *{box-sizing:border-box}
    body{margin:0;padding:24px;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial;
         background:linear-gradient(180deg,#0b1220,#0e1325);color:var(--text)}
    .wrap{max-width:1100px;margin:0 auto}
    .card{background:linear-gradient(180deg,#0b1220 0%, #0f172a 100%);border:1px solid #1f2937;
          border-radius:16px;padding:24px;box-shadow:0 8px 30px rgba(0,0,0,.25)}
    h1{margin:0 0 8px;font-size:28px;letter-spacing:.2px}
    .muted{color:var(--muted);font-size:14px;margin:0 0 16px}
    .field{margin:10px 0;padding:12px;border:1px solid #1f2937;border-radius:12px;background:#0b1220}
    .label{display:block;font-size:12px;color:var(--muted);margin-bottom:4px}
    .value{font-size:16px;line-height:1.5}
    .pill{display:inline-block;padding:6px 10px;border-radius:999px;background:#0b1220;border:1px solid #1f2937;
          font-size:12px;color:var(--muted)}
    .grid{display:grid;grid-template-columns:1.2fr 2.8fr;gap:24px;align-items:start}
    .products{margin-top:24px}
    .product-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px}
    .p-card{background:#0b1220;border:1px solid #1f2937;border-radius:14px;overflow:hidden}
    .thumb{width:100%;aspect-ratio:4/3;object-fit:cover;background:#0a0f1f}
    .p-body{padding:12px}
    .p-title{margin:0 0 6px;font-size:16px}
    .row{display:flex;gap:10px;align-items:center;flex-wrap:wrap;color:var(--muted);font-size:13px}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1><?= $nameC ?></h1>
      <p class="muted">
        ID #<?= $category->getId(); ?> · Créée le <?= format_date($category->getCreatedAt()); ?> ·
        MAJ <?= format_date($category->getUpdatedAt()); ?>
      </p>

      <div class="grid">
        <section>
          <div class="field">
            <span class="label">Description</span>
            <div class="value"><?= nl2br($descC); ?></div>
          </div>
        </section>

        <section class="products">
          <div class="label" style="margin-bottom:8px">Produits de cette catégorie</div>
          <?php if (empty($products)): ?>
            <div class="muted">Aucun produit lié.</div>
          <?php else: ?>
            <div class="product-grid">
              <?php foreach ($products as $p): ?>
                <?php
                  // Préparer l’affichage produit
                  $pName  = htmlspecialchars($p->getName(), ENT_QUOTES, 'UTF-8');
                  $price  = format_price($p->getPrice());
                  $stock  = $p->getQuantity();
                  $photos = $p->getPhotos();
                  $thumb  = '';
                  if (!empty($photos) && is_string($photos[0])) {
                      $thumb = htmlspecialchars($photos[0], ENT_QUOTES, 'UTF-8');
                  }
                ?>
                <article class="p-card">
                  <?php if ($thumb): ?>
                    <img class="thumb" src="<?= $thumb ?>" alt="Photo de <?= $pName ?>">
                  <?php else: ?>
                    <div class="thumb"></div>
                  <?php endif; ?>
                  <div class="p-body">
                    <h3 class="p-title"><?= $pName ?></h3>
                    <div class="row">
                      <span class="pill"><?= $price ?></span>
                      <span class="pill">Stock: <?= $stock ?></span>
                      <span class="pill">#<?= $p->getId(); ?></span>
                    </div>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>
      </div>
    </div>
  </div>
</body>
</html>
