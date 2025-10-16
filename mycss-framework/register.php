<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db_connect.php';

$error = null; $success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';

  if ($username && $email && $password) {
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
      $error = 'Email already registered';
    } else {
      $hash = password_hash($password, PASSWORD_BCRYPT);
      $stmt = $pdo->prepare('INSERT INTO users (username, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())');
      $stmt->execute([$username, $email, $hash, 'user']);
      $success = 'Account created. You can now login.';
    }
  } else {
    $error = 'Please fill in all fields';
  }
}
?>
<h1 class="h1 fade-in">Register</h1>
<?php if ($error): ?>
  <div class="card mt-24" style="border-color:#c44;"><?php echo sanitize($error); ?></div>
<?php endif; ?>
<?php if ($success): ?>
  <div class="card mt-24" style="border-color:#4c4;"><?php echo sanitize($success); ?></div>
<?php endif; ?>
<form method="post" class="card mt-24">
  <div class="form-group">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required>
  </div>
  <div class="form-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>
  </div>
  <div class="form-group">
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
  </div>
  <button type="submit" class="btn ripple">Create Account</button>
</form>
<?php include __DIR__ . '/includes/footer.php'; ?>
