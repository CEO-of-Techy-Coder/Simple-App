<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db_connect.php';

$categories = [];
$docs = [];
try {
  $stmt = $pdo->query('SELECT DISTINCT category FROM docs ORDER BY category');
  $categories = $stmt->fetchAll(PDO::FETCH_COLUMN);
  $active = $_GET['cat'] ?? ($categories[0] ?? null);
  if ($active) {
    $stmt = $pdo->prepare('SELECT id, class_name, example, description FROM docs WHERE category = ? ORDER BY class_name');
    $stmt->execute([$active]);
    $docs = $stmt->fetchAll();
  }
} catch (Throwable $e) {
  $categories = ['Layout','Spacing','Typography','Colors','Components'];
  $docs = [
    ['id'=>1,'class_name'=>'.flex','example'=>'<div class="flex"><div>Item</div><div>Item</div></div>','description'=>'Apply flex layout'],
    ['id'=>2,'class_name'=>'.p-16','example'=>'<div class="p-16 card">Padded box</div>','description'=>'Padding utility'],
  ];
  $active = 'Layout';
}
?>
<div class="flex gap-16">
  <aside class="sidebar glass p-16 round">
    <nav class="flex column gap-12">
      <?php foreach ($categories as $cat): ?>
        <a class="<?php echo $cat===$active ? 'text-blue' : ''; ?>" href="?cat=<?php echo urlencode($cat); ?>"><?php echo sanitize($cat); ?></a>
      <?php endforeach; ?>
    </nav>
  </aside>
  <section class="content">
    <h1 class="h1 fade-in">Documentation</h1>
    <?php foreach ($docs as $row): ?>
      <div class="card mt-24">
        <div class="flex between center">
          <h2 class="h2"><?php echo sanitize($row['class_name']); ?></h2>
          <button class="btn-outline ripple" data-copy="<?php echo sanitize($row['class_name']); ?>">Copy</button>
        </div>
        <p class="muted"><?php echo sanitize($row['description']); ?></p>
        <?php $srcdoc = '<!doctype html><html><head><link rel="stylesheet" href="/mycss-framework/assets/css/framework.css"></head><body style="padding:16px">' . $row['example'] . '</body></html>'; ?>
        <iframe class="preview mt-24" style="width:100%;height:220px;border-radius:12px;border:1px dashed var(--glass-border);" srcdoc="<?php echo htmlspecialchars($srcdoc, ENT_QUOTES); ?>"></iframe>
      </div>
    <?php endforeach; ?>
  </section>
</div>
<script>
  document.querySelectorAll('[data-copy]').forEach(btn => {
    btn.addEventListener('click', () => {
      navigator.clipboard.writeText(btn.getAttribute('data-copy'));
      btn.textContent = 'Copied!';
      setTimeout(() => btn.textContent = 'Copy', 1200);
    });
  });
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
