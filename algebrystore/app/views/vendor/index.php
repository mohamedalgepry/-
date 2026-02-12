<?php ob_start(); ?>
<h2>أفضل البائعين</h2>
<ul class="vendors">
  <?php foreach ($vendors as $vendor): ?>
    <li><?= htmlspecialchars($vendor['store_name'], ENT_QUOTES, 'UTF-8') ?> — ⭐ <?= (float) $vendor['rating'] ?></li>
  <?php endforeach; ?>
</ul>
<?php $content = (string) ob_get_clean(); $seo = ['title' => 'Vendors']; require __DIR__ . '/../layout/base.php'; ?>
