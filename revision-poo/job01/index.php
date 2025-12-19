<?php
declare(strict_types=1);

require __DIR__ . '/Product.php';

function format_price(int $cents): string {
    // 1999 -> "19,99 €"
    return number_format($cents / 100, 2, ',', ' ') . ' €';
}

function format_date(DateTime $dt): string {
    // "16/10/2025 14:32"
    return $dt->format('d/m/Y H:i');
}

// --- Données de démo ---
$product = new Product(
    1,
    'T-Shirt Dev',
    ['img/tshirt-front.jpg', 'img/tshirt-back.jpg'],
    1999,
    'T-shirt 100% coton, coupe unisexe.',
    42,
    new DateTime('now'),
    new DateTime('now')
);

// Sécurité pour l’affichage HTML
$name        = htmlspecialchars($product->getName(), ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($product->getDescription(), ENT_QUOTES, 'UTF-8');
$photos      = $product->getPhotos();
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title><?= $name ?> – Produit</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{--bg:#0f172a;--card:#111827;--muted:#9ca3af;--text:#e5e7eb;--accent:#60a5fa;}
    *{box-sizing:border-box}
    body{margin:0;padding:24px;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,'Helvetica Neue',Arial;
         background:#0b1220;background:linear-gradient(180deg,#0b1220,#0e1325);}
    .wrap{max-width:960px;margin:0 auto}
    .card{background:linear-gradient(180deg,#0b1220 0%, #0f172a 100%);border:1px solid #1f2937;
          border-radius:16px;padding:24px;box-shadow:0 8px 30px rgba(0,0,0,.25);color:var(--text)}
    h1{margin:0 0 8px;font-size:28px;letter-spacing:.2px}
    .muted{color:var(--muted);font-size:14px;margin:0}
    .grid{display:grid;grid-template-columns:2fr 3fr;gap:24px;margin-top:20px}
    .photos{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:10px}
    .photos img{width:100%;aspect-ratio:1/1;object-fit:cover;border-radius:12px;border:1px solid #1f2937}
    .field{margin:10px 0;padding:12px;border:1px solid #1f2937;border-radius:12px;background:#0b1220}
    .label{display:block;font-size:12px;color:var(--muted);margin-bottom:4px}
    .value{font-size:16px}
    .pill{display:inline-block;padding:6px 10px;border-radius:999px;background:#0b1220;border:1px solid #1f2937;
          font-size:12px;color:var(--muted)}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1><?= $name ?></h1>
      <p class="muted">ID #<?= $product->getId(); ?> · Stock <span class="pill"><?= $product->getQuantity(); ?></span></p>

      <div class="grid">
        <section>
          <div class="field">
            <span class="label">Prix</span>
            <div class="value"><?= format_price($product->getPrice()); ?></div>
          </div>

          <div class="field">
            <span class="label">Créé le</span>
            <div class="value"><?= format_date($product->getCreatedAt()); ?></div>
          </div>

          <div class="field">
            <span class="label">Mis à jour le</span>
            <div class="value"><?= format_date($product->getUpdatedAt()); ?></div>
          </div>

          <div class="field">
            <span class="label">Description</span>
            <div class="value"><?= nl2br($description); ?></div>
          </div>
        </section>

        <section>
          <div class="label" style="margin-bottom:8px">Photos</div>
          <div class="photos">
            <?php if (empty($photos)): ?>
              <div class="muted">Aucune photo</div>
            <?php else: ?>
              <?php foreach ($photos as $src): ?>
                <?php $safe = htmlspecialchars($src, ENT_QUOTES, 'UTF-8'); ?>
                <img src="<?= $safe ?>" alt="Photo de <?= $name ?>">
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </section>
      </div>
    </div>
  </div>
</body>
</html>
