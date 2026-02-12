(() => {
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/pwa/sw.js').catch(() => {});
  }

  const analytics = window.__ANALYTICS__;
  const canvas = document.getElementById('chart');
  if (!analytics || !canvas) return;
  const ctx = canvas.getContext('2d');
  const points = analytics.revenue;
  ctx.strokeStyle = '#6ea8fe';
  ctx.lineWidth = 3;
  ctx.beginPath();
  points.forEach((v, i) => {
    const x = 40 + i * 90;
    const y = 180 - (v / Math.max(...points)) * 140;
    i === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
  });
  ctx.stroke();
})();
