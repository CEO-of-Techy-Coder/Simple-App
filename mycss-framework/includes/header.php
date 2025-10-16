<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>MyCSS Framework</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/mycss-framework/assets/css/framework.css" />
  <link rel="stylesheet" href="/mycss-framework/assets/css/style.css" />
  <link rel="stylesheet" href="/mycss-framework/assets/css/tailwind.css" />
</head>
<body class="bg-gradient">
  <header class="ms-nav glass">
    <div class="container flex between center">
      <a class="brand flex center gap-8" href="/mycss-framework/index.php">
        <img src="/mycss-framework/assets/images/logo.svg" alt="logo" class="logo" />
        <span>MyCSS</span>
      </a>
      <nav class="flex gap-16">
        <a href="/mycss-framework/home.php">Overview</a>
        <a href="/mycss-framework/docs.php">Docs</a>
        <a href="/mycss-framework/playground.php">Playground</a>
        <a href="/mycss-framework/builder.php">Builder</a>
        <?php if (isLoggedIn()): ?>
          <?php if (isAdmin()): ?>
          <a href="/mycss-framework/admin.php">Admin</a>
          <?php endif; ?>
          <a class="btn" href="/mycss-framework/logout.php">Logout</a>
        <?php else: ?>
          <a class="btn" href="/mycss-framework/login.php">Login</a>
          <a class="btn-outline" href="/mycss-framework/register.php">Register</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container py-32">
