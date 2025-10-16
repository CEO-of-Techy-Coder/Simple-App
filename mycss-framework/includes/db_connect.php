<?php
 = getenv('DB_HOST') ?: 'localhost';
 = getenv('DB_USER') ?: 'root';
 = getenv('DB_PASS') ?: '';
 = getenv('DB_NAME') ?: 'mycss';
 = new mysqli(, , , );
if (->connect_errno) {
  http_response_code(500);
  die('Failed to connect to MySQL: ' . htmlspecialchars(->connect_error));
}
->set_charset('utf8mb4');
