<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db_connect.php';

// Serve CSS files and log downloads (versioned or ad-hoc)
$versionId = isset($_GET['version_id']) ? (int)$_GET['version_id'] : null;
$path = $_GET['path'] ?? null; // absolute web path starting with /mycss-framework/

$fileFsPath = null;
$downloadFileName = null;
$versionIdForLog = null;

if ($versionId) {
  $stmt = $pdo->prepare('SELECT css_file FROM framework_versions WHERE id = ?');
  $stmt->execute([$versionId]);
  $row = $stmt->fetch();
  if (!$row) {
    http_response_code(404);
    echo 'Version not found';
    exit;
  }
  $webPath = $row['css_file'];
  if (strpos($webPath, '/mycss-framework/') !== 0) {
    http_response_code(400);
    echo 'Invalid file path stored';
    exit;
  }
  $fileFsPath = __DIR__ . substr($webPath, strlen('/mycss-framework'));
  $downloadFileName = basename($fileFsPath) ?: ('version-' . $versionId . '.css');
  $versionIdForLog = $versionId;
} elseif ($path) {
  // Only allow from specific directories
  if (strpos($path, '/mycss-framework/assets/css/framework.css') === 0 ||
      strpos($path, '/mycss-framework/uploads/generated-css/') === 0) {
    $fileFsPath = __DIR__ . substr($path, strlen('/mycss-framework'));
    $downloadFileName = basename($fileFsPath);
  } else {
    http_response_code(403);
    echo 'Forbidden';
    exit;
  }
} else {
  http_response_code(400);
  echo 'Missing parameters';
  exit;
}

if (!is_file($fileFsPath)) {
  http_response_code(404);
  echo 'File not found';
  exit;
}

// Log download
try {
  $stmt = $pdo->prepare('INSERT INTO downloads (user_id, version_id) VALUES (?, ?)');
  $userId = $_SESSION['user_id'] ?? null;
  $stmt->execute([$userId, $versionIdForLog]);
} catch (Throwable $e) {
  // ignore logging errors
}

// Send file
header('Content-Type: text/css');
header('Content-Disposition: attachment; filename="' . $downloadFileName . '"');
header('Content-Length: ' . filesize($fileFsPath));
readfile($fileFsPath);
exit;
