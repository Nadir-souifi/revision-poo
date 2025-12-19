<?php
declare(strict_types=1);

require __DIR__ . '/Product.php';

function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function format_price(int $cents): string { return number_format($cents/100, 2, ',', ' ') . ' €'; }
function euros_to_cents(string $eur): int { return (int) round((float)str_replace(',', '.', $eur) * 100); }
function ensure_set(Product $p, string $prop, mixed $value): void {
    // Utilise un setter s'il existe, sinon Reflection (au cas où tu n’as pas tous les setters).
    $setter = 'set' . ucfirst($prop);
    if (method_exists($p, $setter)) {
        $p->$setter($value);
        return;
    }
    $ref = new ReflectionClass($p);
    if ($ref->hasProperty($prop)) {
        $rp = $ref->getProperty($prop); $rp->setAccessible(true); $rp->setValue($p, $value);
    }
}

// --- PDO & injection ---
$pdo = new PDO('mysql:host=localhost;dbname=draft-shop;charset=utf8', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
Product::setConnection($pdo);

// --- Charger le produit (id via URL) ---
$id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$product = new Product(0,'',[],0,'',0,new DateTime(),new DateTime(),0);
if ($product->findOneById($id) === false) {
    http_response_code(404);
    echo "<!doctype html><meta charset='utf-8'><body style='font-family:system-ui;padding:24px;color:#f5f5f5;background:#0a0a0a'>
            <h1>Produit #$id introuvable</h1>
            <p>Essaye <code>?id=1</code> ou un autre identifiant existant.</p>
          </body>";
    exit;
}

// --- Traitement POST (mise à jour) ---
$updated = false; $error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name        = trim($_POST['name'] ?? $product->getName());
        $priceCents  = isset($_POST['price_eur']) ? euros_to_cents($_POST['price_eur']) : $product->getPrice();
        $quantity    = isset($_POST['quantity']) ? (int)$_POST['quantity'] : $product->getQuantity();
        $categoryId  = isset($_POST['category_id']) ? (int)$_POST['category_id'] : $product->getCategoryId();
        $description = trim($_POST['description'] ?? $product->getDescription());
        $photosRaw   = $_POST['photos'] ?? implode(', ', $product->getPhotos());
        $photos      = array_values(array_filter(array_map(fn($p)=>trim($p), explode(',', $photosRaw)), fn($x)=>$x!==''));

        ensure_set($product, 'name', $name);
        ensure_set($product, 'price', $priceCents);
        ensure_set($product, 'quantity', $quantity);
        ensure_set($product, 'category_id', $categoryId);
        ensure_set($product, 'description', $description);
        ensure_set($product, 'photos', $photos);
        ensure_set($product, 'updatedAt', new DateTime());

        $updated = ($product->update() !== false);
        if (!$updated) $error = "Échec de la mise à jour (SQL).";
    } catch (Throwable $e) {
        $error = "Erreur: " . $e->getMessage();
    }
}

// Variables d’affichage
$name   = h($product->getName());
$desc   = nl2br(h($product->getDescription()));
$priceE = number_format($product->getPrice()/100, 2, '.', '');
$priceF = format_price($product->getPrice());
$stock  = $product->getQuantity();
$catId  = $product->getCategoryId();
$photos = $product->getPhotos();
$photosStr = h(implode(', ', $photos));
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Modifier produit #<?= $product->getId(); ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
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



  .grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:16px}
  @media (max-width:880px){ .grid{grid-template-columns:1fr} }

  .p-card{
    background:linear-gradient(180deg,#0b1220 0%, #0f172a 100%);
    border:1px solid #1f2937;
    border-radius:12px;
    overflow:hidden;
    display:flex;
    flex-direction:column;
    transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease;
  }
  .p-card:hover{
    transform:translateY(-2px);
    box-shadow:0 14px 26px rgba(0,0,0,.45);
    border-color:#1f2937;
  }
  .thumb{width:100%;aspect-ratio:16/9;object-fit:cover;background:#0b1220}
  .p-body{padding:12px;display:flex;flex-direction:column;gap:10px}
  .title{margin:0;font-size:16px;line-height:1.35;font-weight:700}
  .row{display:flex;gap:8px;flex-wrap:wrap;align-items:center;color:var(--muted);font-size:12.5px}
  .pill{display:inline-block;padding:6px 10px;border-radius:999px;background:#0b1220;border:1px solid #1f2937}

  a.btn, button.btn{
    display:inline-block;margin-top:4px;padding:10px 12px;border-radius:10px;border:1px solid var(--accent);
    text-decoration:none;color:var(--text);background:transparent;font-weight:700;width:max-content;
    transition:background .18s ease, color .18s ease, box-shadow .18s ease;cursor:pointer;
  }
  a.btn:hover, button.btn:hover{ background:var(--accent); color:#0b1220; box-shadow:0 6px 18px rgba(96,165,250,.25); }

  .empty{border:1px dashed #1f2937;border-radius:12px;padding:18px;text-align:center;color:var(--muted);background:#0b1220}

  /* Formulaire */
  .form{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:8px}
  .form .full{grid-column:1 / -1}
  .field{display:flex;flex-direction:column;gap:6px}
  .label{font-size:13px;color:var(--muted)}
  .input,.textarea{
    background:#0b1220;border:1px solid #1f2937;border-radius:10px;color:var(--text);padding:10px 12px;font-size:14px
  }
  .textarea{min-height:86px;resize:vertical}
  a:focus-visible,.btn:focus-visible,.input:focus-visible,.textarea:focus-visible{
    outline:2px solid var(--accent);outline-offset:2px;border-radius:10px;
  }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1>Modifier le produit</h1>
      <p class="muted">ID #<?= $product->getId(); ?> — <?= $updated ? '✅ Mis à jour' : 'Affiché' ?></p>

      <?php if ($error): ?>
        <div class="empty" style="border-color:#6b1b1b;color:#ffb3b3">⚠️ <?= h($error) ?></div>
      <?php endif; ?>

      <div class="grid">
        <!-- Formulaire d’édition -->
        <section class="p-card" style="padding:12px">
          <form method="post" class="form">
            <div class="field">
              <label class="label" for="name">Nom</label>
              <input class="input" id="name" name="name" required value="<?= $name ?>">
            </div>
            <div class="field">
              <label class="label" for="price_eur">Prix (€)</label>
              <input class="input" id="price_eur" name="price_eur" type="number" step="0.01" min="0" required value="<?= h($priceE) ?>">
            </div>
            <div class="field">
              <label class="label" for="quantity">Stock</label>
              <input class="input" id="quantity" name="quantity" type="number" step="1" min="0" required value="<?= $stock ?>">
            </div>
            <div class="field">
              <label class="label" for="category_id">Catégorie ID</label>
              <input class="input" id="category_id" name="category_id" type="number" step="1" min="1" required value="<?= $catId ?>">
            </div>
            <div class="field full">
              <label class="label" for="photos">Photos (séparées par des virgules)</label>
              <input class="input" id="photos" name="photos" value="<?= $photosStr ?>">
            </div>
            <div class="field full">
              <label class="label" for="description">Description</label>
              <textarea class="textarea" id="description" name="description"><?= str_replace('<br />', '', $desc) ?></textarea>
            </div>
            <div class="field full">
              <button class="btn" type="submit">Enregistrer</button>
              <a class="btn" href="?id=<?= $product->getId(); ?>">Annuler</a>
            </div>
          </form>
        </section>

        <!-- Carte produit -->
        <section class="p-card">
          <?php
            $thumb = '';
            if (!empty($photos) && is_string($photos[0])) { $thumb = h($photos[0]); }
          ?>
          <?php if ($thumb): ?>
            <img class="thumb" src="<?= $thumb ?>" alt="Photo de <?= $name ?>">
          <?php else: ?>
            <div class="thumb"></div>
          <?php endif; ?>
          <div class="p-body">
            <h3 class="title"><?= $name ?></h3>
            <div class="row">
              <span class="pill"><?= $priceF ?></span>
              <span class="pill">Stock: <?= $stock ?></span>
              <span class="pill">#<?= $product->getId(); ?></span>
              <span class="pill">Cat: #<?= $catId ?></span>
            </div>
            <div class="row" style="margin-top:6px"><?= $desc ?></div>
            <a class="btn" href="?id=<?= $product->getId(); ?>">Recharger</a>
          </div>
        </section>
      </div>
    </div>
  </div>
</body>
</html>
