<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db_connect.php';

$generatedPath = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $includeColors = isset($_POST['colors']);
  $includeSpacing = isset($_POST['spacing']);
  $includeShadows = isset($_POST['shadows']);

  $css = "/* Generated MyCSS build */\n:root{--ms-blue:#0078D4;--text:#e8eefb;}\n";
  if ($includeColors) {
    $css .= ".bg-blue{background:#0078D4}.text-blue{color:#0078D4}\n";
  }
  if ($includeSpacing) {
    $css .= ".p-16{padding:16px}.py-24{padding-block:24px}\n";
  }
  if ($includeShadows) {
    $css .= ".shadow-lg{box-shadow:0 10px 30px rgba(0,0,0,.25)}\n";
  }

  $fileName = 'mycss-' . date('Ymd-His') . '.css';
  $path = __DIR__ . '/uploads/generated-css/' . $fileName;
  file_put_contents($path, $css);
  $generatedPath = '/mycss-framework/uploads/generated-css/' . $fileName;
}
?>
<h1 class="h1 fade-in">CSS Builder</h1>
<p class="muted mt-24">Choose utilities to include and generate a downloadable CSS file.</p>
<form id="builder-form" method="post" class="card mt-24">
  <div class="form-group">
    <input type="checkbox" id="colors" name="colors" checked>
    <label for="colors">Colors</label>
  </div>
  <div class="form-group">
    <input type="checkbox" id="spacing" name="spacing" checked>
    <label for="spacing">Spacing</label>
  </div>
  <div class="form-group">
    <input type="checkbox" id="shadows" name="shadows">
    <label for="shadows">Shadows</label>
  </div>
  <button type="submit" class="btn ripple">Generate</button>
</form>
<?php if ($generatedPath): ?>
  <div class="card mt-24">
    <p>Generated file ready.</p>
    <a class="btn" href="<?php echo '/mycss-framework/download.php?path=' . urlencode($generatedPath); ?>">Download CSS</a>
  </div>
<?php endif; ?>
<script src="/mycss-framework/assets/js/builder.js"></script>
<?php include __DIR__ . '/includes/footer.php'; ?>
