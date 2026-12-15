<?php
// SkillSetu Nepal — PDO MySQL Database Connection
// Configure credentials via environment variables or local XAMPP defaults below.

$DB_HOST = getenv('SKILLSETU_DB_HOST') ?: '127.0.0.1';
$DB_NAME = getenv('SKILLSETU_DB_NAME') ?: 'skillsetu_nepal';
$DB_USER = getenv('SKILLSETU_DB_USER') ?: 'root';
$DB_PASS = getenv('SKILLSETU_DB_PASS') ?: '';

$pdo = null;
$db_error = null;

try {
    $dsn = "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4";
    $pdo = new PDO($dsn, $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    // Safe error handling: never expose raw credentials or stack traces to end users
    error_log('SkillSetu DB Connection Error: ' . $e->getMessage());
    $db_error = 'Database connection is not ready yet. Please start MySQL in XAMPP and import database/skillsetu_nepal.sql.';
}
