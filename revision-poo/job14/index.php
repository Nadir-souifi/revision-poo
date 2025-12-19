<?php
declare(strict_types=1);

require __DIR__ . '/Product.php';
require __DIR__ . '/Clothing.php';
require __DIR__ . '/Electronic.php';

function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function format_price(int $cents): string { return number_format($cents/100, 2, ',', ' ') . ' €'; }

// Démo : deux instances (sans BDD pour Job 11)
$tee = new Clothing(
  id: 0,
  name: 'T-Shirt Dev',
  photos: ['img/t1.jpg','img/t1b.jpg'],
  price: 1999,
  description: 'Coton, coupe droite.',
  quantity: 50,
  createdAt: new DateTime(),
  updatedAt: new DateTime(),
  category_id: 1,
  size: 'M',
  color: 'Noir',
  type: 'T-Shirt',
  material_fee: 200
);

$phone = new Electronic(
  id: 0,
  name: 'Smartphone X',
  photos: ['img/p1.jpg'],
  price: 29999,
  description: '128 Go, écran OLED.',
  quantity: 12,
  createdAt: new DateTime(),
  updatedAt: new DateTime(),
  category_id: 2,
  brand: 'Acme',
  waranty_fee: 2499
);

$products = [$tee, $phone];
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Job 11 — Clothing & Electronic</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- TON CSS -->
  <style>
  /* Palette inspirée "PH": noir, blanc, accent orange */
  :root{
    --bg:#0f172a;
    --card:#111827;
    --muted:#9ca3af;
    --text:#e5e7eb;
    --accent:#60a5fa;
  }

  *{box-sizing:border-box}
  html,body{height:100%}
  body{
    margin:0;
    padding:24px;
    font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,"Helvetica Neue",Arial;
    background:linear-gradient(180deg,#0b1220,#0e1325);
    color:var(--text);
  }

  .wrap{max-width:1200px;margin:0 auto}

  .card{
    background:linear-gradient(180deg,#0b1220 0%, #0f172a 100%);
    border:1px solid #1f2937;
    border-radius:14px;
    padding:24px;
    box-shadow:0 10px 30px rgba(0,0,0,.35);
  }

  h1{
    margin:0 0 6px;
    font-size:28px;
    letter-spacing:.2px;
    font-weight:800;
  }

  .muted{
    color:var(--muted);
    font-size:14px;
    margin:0 0 16px;
  }



  .grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:18px;
    margin-top:16px;
  }

  .p-card{
    background:var(--card);
    border:1px solid var(--border);
    border-radius:12px;
    overflow:hidden;
    display:flex;
    flex-direction:column;
    transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease;
  }
  .p-card:hover{
    transform:translateY(-2px);
    box-shadow:0 14px 26px rgba(0,0,0,.45);
  }
  .thumb{
    width:100%;
    aspect-ratio:16/9;
    object-fit:cover;
    background:#0a0f1f;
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
    background:#0b0b0b;
    border:1px solid #222;
  }

  /* Bouton “PH”: fond noir, liseré orange, hover rempli */
  a.btn{
    display:inline-block;
    margin-top:4px;
    padding:10px 12px;
    border-radius:10px;
    border:1px solid var(--accent);
    text-decoration:none;
    color:var(--text);
    background:transparent;
    font-weight:700;
    width:max-content;
    transition:background .18s ease, color .18s ease, box-shadow .18s ease;
  }
  a.btn:hover{
    background:var(--accent);
    color:#111;
    box-shadow:0 6px 18px rgba(255,153,0,.25);
  }

  .empty{
    border:1px dashed #2a2a2a;
    border-radius:12px;
    padding:18px;
    text-align:center;
    color:var(--muted);
    background:#0b0b0b;
  }

  /* Accessibilité & focus visibles */
  a:focus-visible, .btn:focus-visible{
    outline:2px solid var(--accent-200);
    outline-offset:2px;
    border-radius:10px;
  }

  /* Petits écrans */
  @media (max-width:520px){
    body{padding:16px}
    .card{padding:18px}
    .grid{gap:14px}
    .title{font-size:15px}
  }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1>Job 14  — Produits spécialisés</h1>
      <p class="muted">Deux classes qui héritent de <code>Product</code> : <strong>Clothing</strong> et <strong>Electronic</strong>.</p>

      <div class="grid">
        <?php foreach ($products as $p): ?>
          <?php
            $name   = h($p->getName());
            $price  = format_price($p->getPrice());
            $stock  = $p->getQuantity();
            $photos = $p->getPhotos();
            $thumb  = (!empty($photos) && is_string($photos[0])) ? h($photos[0]) : '';
            $type   = $p instanceof Clothing ? 'Clothing' : ($p instanceof Electronic ? 'Electronic' : 'Product');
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
                <span class="pill"><?= $type ?></span>
              </div>

              <?php if ($p instanceof Clothing): ?>
                <div class="row">
                  <span class="pill">Taille: <?= h($p->getSize()) ?></span>
                  <span class="pill">Couleur: <?= h($p->getColor()) ?></span>
                  <span class="pill">Type: <?= h($p->getType()) ?></span>
                  <span class="pill">Matériaux: +<?= format_price($p->getMaterialFee()) ?></span>
                </div>
              <?php elseif ($p instanceof Electronic): ?>
                <div class="row">
                  <span class="pill">Marque: <?= h($p->getBrand() ?? '') ?></span>
                  <span class="pill">Garantie: +<?= format_price($p->getWarantyFee()) ?></span>
                </div>
              <?php endif; ?>

              <a class="btn" href="#">Voir détails</a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</body>
</html>
