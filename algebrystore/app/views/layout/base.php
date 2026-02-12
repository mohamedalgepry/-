<!doctype html>
<html lang="ar" dir="rtl" data-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($seo['title'] ?? 'Algebrystore', ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description" content="<?= htmlspecialchars($seo['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
  <link rel="canonical" href="<?= htmlspecialchars($seo['canonical'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
  <link rel="manifest" href="/pwa/manifest.json">
  <link rel="stylesheet" href="/public/assets/css/app.css?v=1.0.0">
</head>
<body>
  <header class="site-header">
    <h1>Algebrystore</h1>
    <nav>
      <a href="/">الرئيسية</a>
      <a href="/vendors">البائعون</a>
      <a href="/admin/dashboard">لوحة الإدارة</a>
    </nav>
  </header>
  <main><?= $content ?></main>
  <script src="/public/assets/js/app.js" defer></script>
</body>
</html>
