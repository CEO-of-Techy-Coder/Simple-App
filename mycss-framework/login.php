<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db_connect.php';

$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($email && $password) {
    $stmt = $pdo->prepare('SELECT id, username, email, password, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id'];
      $_SESSION['username'] = $user['username'];
      $_SESSION['role'] = $user['role'];
      redirect('/mycss-framework/home.php');
    } else {
      $error = 'Invalid credentials';
    }
  } else {
    $error = 'Please fill in all fields';
  }
}
?>
<h1 class="h1 fade-in">Login</h1>
<?php if ($error): ?>
  <div class="card mt-24" style="border-color:#c44;"><?php echo sanitize($error); ?></div>
<?php endif; ?>
<form method="post" class="card mt-24" autocomplete="on">
  <div class="form-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>
  </div>
  <div class="form-group">
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
  </div>
  <button type="submit" class="btn ripple">Login</button>
  <a href="/mycss-framework/register.php" class="btn-outline" style="margin-left:8px">Register</a>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
