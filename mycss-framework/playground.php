<?php include __DIR__ . '/includes/header.php'; ?>
<h1 class="h1 fade-in">Playground</h1>
<p class="muted mt-24">Write HTML using MyCSS classes in the editor. View live preview on the right and export as HTML.</p>
<div class="grid" style="grid-template-columns:1fr 1fr; gap: 16px; margin-top: 16px;">
  <div class="card">
    <label for="playground-input">HTML</label>
    <textarea id="playground-input" rows="14" class="mt-24" placeholder="<div class='card p-24'>Hello MyCSS</div>"></textarea>
    <button id="export-html" class="btn mt-24 ripple">Export HTML</button>
  </div>
  <div class="card">
    <label>Preview</label>
    <iframe id="playground-preview" class="mt-24" style="width:100%;height:400px;border-radius:12px;border:1px solid rgba(255,255,255,.14);"></iframe>
  </div>
</div>
<script src="/mycss-framework/assets/js/playground.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
