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

// Donner la connexion à Product (pour findOneById)
Product::setConnection($pdo);

// id demandé (URL ?id=...)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 7;

// Instance “vide”, puis hydratation via findOneById
$product = new Product(0, '', [], 0, '', 0, new DateTime(), new DateTime(), 0);
$found = $product->findOneById($id);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title><?= $found ? htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8') : "Produit introuvable" ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{--bg:#0f172a;--card:#111827;--muted:#9ca3af;--text:#e5e7eb;--accent:#60a5fa;}
    *{box-sizing:border-box}
    body{margin:0;padding:24px;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial;
         background:linear-gradient(180deg,#0b1220,#0e1325);color:var(--text)}
    .wrap{max-width:1100px;margin:0 auto}
    .card{background:linear-gradient(180deg,#0b1220 0%, #0f172a 100%);
          border:1px solid #1f2937;border-radius:16px;padding:24px;box-shadow:0 8px 30px rgba(0,0,0,.25)}
    h1{margin:0 0 8px;font-size:28px;letter-spacing:.2px}
    .muted{color:var(--muted);font-size:14px;margin:0 0 16px}
    .field{margin:10px 0;padding:12px;border:1px solid #1f2937;border-radius:12px;background:#0b1220}
    .label{display:block;font-size:12px;color:var(--muted);margin-bottom:4px}
    .value{font-size:16px;line-height:1.5}
    .pill{display:inline-block;padding:6px 10px;border-radius:999px;background:#0b1220;border:1px solid #1f2937;
          font-size:12px;color:var(--muted)}
    .grid{display:grid;grid-template-columns:1.4fr 2.6fr;gap:24px;align-items:start}
    .photos{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:10px}
    .photos img{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:12px;border:1px solid #1f2937;background:#0a0f1f}
    .empty{border:1px dashed #1f2937;border-radius:12px;padding:14px;text-align:center;color:var(--muted)}
    a.btn{display:inline-block;margin-top:8px;padding:8px 12px;border-radius:10px;border:1px solid #1f2937;
         text-decoration:none;color:var(--text);background:#0b1220}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <?php if ($found === false): ?>
        <h1>Produit introuvable</h1>
        <p class="muted">Aucun produit avec l’id demandé. Essaie avec un autre id dans l’URL, ex. <code>?id=1</code>.</p>
        <a class="btn" href="?id=1">Voir produit #1</a>
      <?php else: ?>
        <?php
          $name   = htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8');
          $desc   = htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8');
          $price  = format_price($product->getPrice());
          $photos = $product->getPhotos();
        ?>
        <h1><?= $name ?></h1>
        <p class="muted">
          ID #<?= $product->getId(); ?> · Prix <span class="pill"><?= $price ?></span> ·
          Stock <span class="pill"><?= $product->getQuantity(); ?></span>
        </p>

        <div class="grid">
          <section>
            <div class="field">
              <span class="label">Description</span>
              <div class="value"><?= nl2br($desc); ?></div>
            </div>

            <div class="field">
              <span class="label">Dates</span>
              <div class="value">
                Créé le <?= format_date($product->getCreatedAt()); ?> ·
                MAJ <?= format_date($product->getUpdatedAt()); ?>
              </div>
            </div>

            <div class="field">
              <span class="label">Catégorie ID</span>
              <div class="value">#<?= $product->getCategoryId(); ?></div>
            </div>

            <div class="field">
              <span class="label">Changer d’ID</span>
              <div class="value">Ajoute <code>?id=ID</code> à l’URL (ex: <code>?id=2</code>).</div>
            </div>
          </section>

          <section>
            <div class="label" style="margin-bottom:8px">Photos</div>
            <?php if (empty($photos)): ?>
              <div class="empty">Aucune photo disponible</div>
            <?php else: ?>
              <div class="photos">
                <?php foreach ($photos as $src): ?>
                  <?php $safe = is_string($src) ? htmlspecialchars($src, ENT_QUOTES, 'UTF-8') : ''; ?>
                  <?php if ($safe): ?>
                    <img src="<?= $safe ?>" alt="Photo de <?= $name ?>">
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </section>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
