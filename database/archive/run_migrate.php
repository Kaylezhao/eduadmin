<?php
// Simple migration script - uses PDO directly
$host = '127.0.0.1';
$port = '3306';
$dbname = 'eduadmin';
$user = 'root';
$pass = 'root';

$pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$files = ['database/migrate/seed_homepage_config.sql'];

foreach ($files as $f) {
    try {
        $sql = file_get_contents($f);
        $pdo->exec($sql);
        echo "OK: $f\n";
    } catch (PDOException $e) {
        echo "ERR: $f - " . $e->getMessage() . "\n";
    }
}
echo "All Done.\n";
