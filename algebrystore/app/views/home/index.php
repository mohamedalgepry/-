<?php ob_start(); ?>
<section class="hero">
  <h2>منصة تجارة إلكترونية مؤسسية متعددة البائعين</h2>
  <p>أداء عالي، أمان متقدم، وواجهة عربية أولاً.</p>
</section>
<section class="grid">
  <?php foreach ($products as $product): ?>
    <article class="card">
      <h3><?= htmlspecialchars($product['name_ar'] ?: $product['name_en'], ENT_QUOTES, 'UTF-8') ?></h3>
      <p><?= (float) $product['price'] ?> SAR</p>
      <small>المخزون: <?= (int) $product['stock'] ?></small>
    </article>
  <?php endforeach; ?>
</section>
<?php $content = (string) ob_get_clean(); require __DIR__ . '/../layout/base.php'; ?>
