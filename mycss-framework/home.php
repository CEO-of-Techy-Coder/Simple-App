<?php include __DIR__ . '/includes/header.php'; ?>
<section>
  <h1 class="h1 fade-in">Overview</h1>
  <p class="muted mt-24">MyCSS is a lightweight utility framework with Microsoft-inspired aesthetics. Download the base CSS or generate a custom build.</p>
  <div class="card mt-24">
    <h2 class="h2">Download</h2>
    <a class="btn mt-24" href="/mycss-framework/download.php?path=/mycss-framework/assets/css/framework.css">Download framework.css</a>
  </div>

  <div class="grid grid-3 mt-24">
    <div class="card">
      <h3 class="h2">Spacing</h3>
      <pre><code>.p-16 { padding: 16px; }
.py-24 { padding-block: 24px; }</code></pre>
    </div>
    <div class="card">
      <h3 class="h2">Layout</h3>
      <pre><code>.flex { display: flex; }
.between { justify-content: space-between; }</code></pre>
    </div>
    <div class="card">
      <h3 class="h2">Colors</h3>
      <pre><code>.bg-blue { background: var(--ms-blue); }
.text-blue { color: var(--ms-blue); }</code></pre>
    </div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
