<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_HOST = '127.0.0.1';
$DB_NAME = 'SmartBankingDB';
$DB_USER = 'root';
$DB_PASS = '';
$DB_PORTS = ['3306', '3307'];

$pdo = null;
$lastError = '';

foreach ($DB_PORTS as $DB_PORT) {
    try {
        $pdo = new PDO(
            "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
            $DB_USER,
            $DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]
        );
        break;
    } catch (PDOException $e) {
        $lastError = $e->getMessage();
    }
}

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_PRETTY_PRINT);
    exit;
}

if (!$pdo) {
    json_response([
        'success' => false,
        'message' => 'Database connection failed. Import database.sql in phpMyAdmin and check includes/config.php.',
        'error' => $lastError,
    ], 500);
}

function input_data(): array
{
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);
    if (is_array($json)) {
        return $json;
    }
    return $_POST ?? [];
}

function require_auth(): void
{
    if (empty($_SESSION['admin_id'])) {
        json_response(['success' => false, 'message' => 'Unauthorized. Please login again.'], 401);
    }
}

function clean_string($value): string
{
    return trim((string) $value);
}

function positive_money($value): float
{
    if (!is_numeric($value)) {
        json_response(['success' => false, 'message' => 'Amount must be numeric.'], 422);
    }
    $amount = round((float) $value, 2);
    if ($amount <= 0) {
        json_response(['success' => false, 'message' => 'Amount must be greater than 0.00.'], 422);
    }
    return $amount;
}

function validate_account_number(string $accountNumber): void
{
    if (!preg_match('/^ACC[0-9]{6,17}$/', $accountNumber)) {
        json_response(['success' => false, 'message' => 'Account number must start with ACC and contain digits after it.'], 422);
    }
}
