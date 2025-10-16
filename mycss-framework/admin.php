<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db_connect.php';
requireAdmin();

$tab = $_GET['tab'] ?? 'docs';

function post($key, $default = '') { return trim($_POST[$key] ?? $default); }

// CRUD for docs
if ($tab === 'docs') {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create'])) {
      $stmt = $pdo->prepare('INSERT INTO docs (category, class_name, example, description) VALUES (?, ?, ?, ?)');
      $stmt->execute([post('category'), post('class_name'), post('example'), post('description')]);
    } elseif (isset($_POST['update'])) {
      $stmt = $pdo->prepare('UPDATE docs SET category=?, class_name=?, example=?, description=? WHERE id=?');
      $stmt->execute([post('category'), post('class_name'), post('example'), post('description'), (int)$_POST['id']]);
    } elseif (isset($_POST['delete'])) {
      $stmt = $pdo->prepare('DELETE FROM docs WHERE id=?');
      $stmt->execute([(int)$_POST['id']]);
    }
  }
  $docs = $pdo->query('SELECT * FROM docs ORDER BY category, class_name')->fetchAll();
}

// Framework versions
if ($tab === 'versions') {
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['create'])) {
      $stmt = $pdo->prepare('INSERT INTO framework_versions (version, css_file, created_at) VALUES (?, ?, NOW())');
      $stmt->execute([post('version'), post('css_file')]);
    } elseif (isset($_POST['delete'])) {
      $stmt = $pdo->prepare('DELETE FROM framework_versions WHERE id=?');
      $stmt->execute([(int)$_POST['id']]);
    }
  }
  $versions = $pdo->query('SELECT * FROM framework_versions ORDER BY created_at DESC')->fetchAll();
  // Download counts per version
  $countByVersion = [];
  try {
    $stmt = $pdo->query('SELECT version_id, COUNT(*) AS c FROM downloads GROUP BY version_id');
    foreach ($stmt as $r) {
      if ($r['version_id'] !== null) {
        $countByVersion[(int)$r['version_id']] = (int)$r['c'];
      }
    }
  } catch (Throwable $e) {
    $countByVersion = [];
  }
}

// Users
if ($tab === 'users') {
  $users = $pdo->query('SELECT id, username, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
}
?>
<h1 class="h1 fade-in">Admin Dashboard</h1>
<nav class="flex gap-12 mt-24">
  <a class="btn-outline" href="?tab=docs">Docs</a>
  <a class="btn-outline" href="?tab=versions">Versions</a>
  <a class="btn-outline" href="?tab=users">Users</a>
  <a class="btn-outline" href="?tab=analytics">Analytics</a>
</nav>

<?php if ($tab === 'docs'): ?>
  <section class="mt-24 card">
    <h2 class="h2">Manage Docs</h2>
    <form method="post" class="grid" style="grid-template-columns:repeat(2,minmax(0,1fr)); gap: 12px; margin-top: 12px;">
      <input name="category" placeholder="Category" required>
      <input name="class_name" placeholder="Class name" required>
      <textarea name="description" placeholder="Description"></textarea>
      <textarea name="example" placeholder="Example HTML"></textarea>
      <button class="btn" name="create" value="1">Create</button>
    </form>
    <table class="table mt-24">
      <thead><tr><th>ID</th><th>Category</th><th>Class</th><th>Description</th><th>Example</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($docs as $d): ?>
          <tr>
            <td><?php echo $d['id']; ?></td>
            <td><?php echo sanitize($d['category']); ?></td>
            <td><?php echo sanitize($d['class_name']); ?></td>
            <td><?php echo sanitize($d['description']); ?></td>
            <td><code><?php echo sanitize($d['example']); ?></code></td>
            <td>
              <form method="post" style="display:inline-grid; grid-template-columns: repeat(5,1fr); gap: 6px;">
                <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                <input name="category" value="<?php echo sanitize($d['category']); ?>">
                <input name="class_name" value="<?php echo sanitize($d['class_name']); ?>">
                <input name="description" value="<?php echo sanitize($d['description']); ?>">
                <input name="example" value="<?php echo htmlspecialchars($d['example'], ENT_QUOTES); ?>">
                <button class="btn" name="update" value="1">Update</button>
                <button class="btn-outline" name="delete" value="1">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
<?php endif; ?>

<?php if ($tab === 'versions'): ?>
  <section class="mt-24 card">
    <h2 class="h2">Framework Versions</h2>
    <form method="post" class="flex gap-12 mt-24">
      <input name="version" placeholder="Version e.g. 1.0.0" required>
      <input name="css_file" placeholder="/mycss-framework/assets/css/framework.css" required>
      <button class="btn" name="create" value="1">Add</button>
    </form>
    <table class="table mt-24">
      <thead><tr><th>ID</th><th>Version</th><th>File</th><th>Created</th><th>Downloads</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($versions as $v): ?>
          <tr>
            <td><?php echo $v['id']; ?></td>
            <td><?php echo sanitize($v['version']); ?></td>
            <td><code><?php echo sanitize($v['css_file']); ?></code></td>
            <td><?php echo $v['created_at']; ?></td>
            <td><?php echo $countByVersion[$v['id']] ?? 0; ?></td>
            <td>
              <a class="btn-outline" href="/mycss-framework/download.php?version_id=<?php echo $v['id']; ?>">Download</a>
              <form method="post" style="display:inline-block; margin-left: 8px;">
                <input type="hidden" name="id" value="<?php echo $v['id']; ?>">
                <button class="btn-outline" name="delete" value="1">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
<?php endif; ?>

<?php if ($tab === 'users'): ?>
  <section class="mt-24 card">
    <h2 class="h2">Users</h2>
    <table class="table mt-24">
      <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?php echo $u['id']; ?></td>
            <td><?php echo sanitize($u['username']); ?></td>
            <td><?php echo sanitize($u['email']); ?></td>
            <td><?php echo sanitize($u['role']); ?></td>
            <td><?php echo $u['created_at']; ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </section>
<?php endif; ?>

<?php if ($tab === 'analytics'): ?>
  <?php
    $labels = [];
    $values = [];
    try {
      $stmt = $pdo->query("SELECT DATE(`timestamp`) as d, COUNT(*) as c FROM downloads WHERE `timestamp` >= DATE_SUB(CURRENT_DATE(), INTERVAL 14 DAY) GROUP BY DATE(`timestamp`) ORDER BY d");
      foreach ($stmt as $r) { $labels[] = $r['d']; $values[] = (int)$r['c']; }
    } catch (Throwable $e) { /* ignore */ }
  ?>
  <section class="mt-24 card">
    <h2 class="h2">Downloads (last 14 days)</h2>
    <canvas id="dlChart" height="120"></canvas>
  </section>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    const dlCtx = document.getElementById('dlChart');
    const dlChart = new Chart(dlCtx, {
      type: 'line',
      data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
          label: 'Downloads',
          data: <?php echo json_encode($values); ?>,
          borderColor: '#0078D4',
          backgroundColor: 'rgba(0,120,212,0.25)',
          tension: 0.35,
          fill: true,
        }]
      },
      options: { scales: { y: { beginAtZero: true } } }
    });
  </script>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
