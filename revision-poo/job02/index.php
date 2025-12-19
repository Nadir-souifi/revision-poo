<?php
declare(strict_types=1);

require __DIR__ . '/Category.php';

function format_date(DateTime $dt): string {
    return $dt->format('d/m/Y H:i');
}

// Démo simple
$category = new Category(
    id: 3,
    name: 'Vêtements',
    description: "Tous les articles textile : t-shirts, sweats, pantalons.",
    createdAt: new DateTime('now'),
    updatedAt: new DateTime('now')
);

// Sécurisation affichage
$name        = htmlspecialchars($category->getName(), ENT_QUOTES, 'UTF-8');
$description = htmlspecialchars($category->getDescription(), ENT_QUOTES, 'UTF-8');
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Catégorie — <?= $name ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{--bg:#0f172a;--muted:#9ca3af;--text:#e5e7eb;}
    body{margin:0;padding:24px;font-family:system-ui,-apple-system,Segoe UI,Roboto,Ubuntu,Arial;
         background:linear-gradient(180deg,#0b1220,#0e1325);color:var(--text)}
    .wrap{max-width:720px;margin:0 auto}
    .card{background:linear-gradient(180deg,#0b1220 0%, #0f172a 100%);
          border:1px solid #1f2937;border-radius:16px;padding:24px;box-shadow:0 8px 30px rgba(0,0,0,.25)}
    h1{margin:0 0 8px;font-size:28px}
    .muted{color:var(--muted);font-size:14px;margin:0 0 16px}
    .field{margin:10px 0;padding:12px;border:1px solid #1f2937;border-radius:12px;background:#0b1220}
    .label{display:block;font-size:12px;color:var(--muted);margin-bottom:4px}
    .value{font-size:16px;line-height:1.5}
    .pill{display:inline-block;padding:6px 10px;border-radius:999px;background:#0b1220;border:1px solid #1f2937;
          font-size:12px;color:var(--muted)}
  </style>
</head>
<body>
  <div class="wrap">
    <div class="card">
      <h1><?= $name ?></h1>
      <p class="muted">ID #<?= $category->getId(); ?> · Créée le <?= format_date($category->getCreatedAt()); ?></p>

      <div class="field">
        <span class="label">Description</span>
        <div class="value"><?= nl2br($description); ?></div>
      </div>

      <div class="field">
        <span class="label">Dernière mise à jour</span>
        <div class="value"><?= format_date($category->getUpdatedAt()); ?></div>
      </div>

      <p class="muted" style="margin-top:16px">
        Produits liés : <span class="pill">non chargés </span>
      </p>
    </div>
  </div>
</body>
</html>
