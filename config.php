<?php
// Tren hosting: dung config.local.php (GitHub Actions tao tu secrets)
// Trong Docker: dung bien moi truong
if (file_exists(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';
} else {
    $db_host = getenv('DB_HOST') ?: 'db';
    $db_name = getenv('DB_NAME') ?: 'de03';
    $db_user = getenv('DB_USER') ?: 'root';
    $db_pass = getenv('DB_PASS') ?: 'root';
}