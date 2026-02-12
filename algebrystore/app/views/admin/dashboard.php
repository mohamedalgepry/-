<?php ob_start(); ?>
<h2>لوحة التحليلات المتقدمة</h2>
<div class="kpis">
  <div class="kpi">Sales Growth: <?= $metrics['sales_growth'] ?>%</div>
  <div class="kpi">Conversion: <?= $metrics['conversion_rate'] ?>%</div>
</div>
<canvas id="chart" width="600" height="220"></canvas>
<script>
window.__ANALYTICS__ = <?= json_encode($metrics, JSON_UNESCAPED_UNICODE) ?>;
</script>
<?php $content = (string) ob_get_clean(); $seo = ['title' => 'Admin Dashboard']; require __DIR__ . '/../layout/base.php'; ?>
