<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyCSS Framework</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/mycss-framework/assets/css/framework.css">
  <link rel="stylesheet" href="/mycss-framework/assets/css/style.css">
  <script defer src="/mycss-framework/assets/js/main.js"></script>
</head>
<body>
  <header class="site-header glass">
    <div class="container flex items-center justify-between">
      <a href="/mycss-framework/index.php" class="brand flex items-center gap-2">
        <img src="/mycss-framework/assets/images/logo.png" alt="Logo" class="logo">
        <span class="brand-name">MyCSS</span>
      </a>
      <nav class="nav">
        <a href="/mycss-framework/home.php">Home</a>
        <a href="/mycss-framework/docs.php">Docs</a>
        <a href="/mycss-framework/playground.php">Playground</a>
        <a href="/mycss-framework/builder.php">Builder</a>
      </nav>
      <div class="auth">
        <?php if(isset(['user'])): ?>
          <a class="btn outline" href="/mycss-framework/admin.php">Dashboard</a>
          <a class="btn danger" href="/mycss-framework/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn" href="/mycss-framework/login.php">Login</a>
          <a class="btn primary" href="/mycss-framework/register.php">Sign up</a>
        <?php endif; ?>
      </div>
    </div>
  </header>
  <main class="site-main">
