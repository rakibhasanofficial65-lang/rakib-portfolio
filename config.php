<?php

// =====================================================
// SESSION
// =====================================================

$isVercel = getenv('VERCEL') === '1';

if (session_status() === PHP_SESSION_NONE) {
    if ($isVercel) {
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/',
            'secure' => true,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
    }

    session_start();
}

// =====================================================
// DATABASE CONFIGURATION
// =====================================================

if ($isVercel) {

    // TiDB Cloud
    $dbHost = getenv('TIDB_HOST');
    $dbPort = getenv('TIDB_PORT') ?: '4000';
    $dbName = getenv('TIDB_DATABASE');
    $dbUser = getenv('TIDB_USER');
    $dbPass = getenv('TIDB_PASSWORD');

} else {

    // Local XAMPP
    $dbHost = 'localhost';
    $dbPort = '3306';
    $dbName = 'rakib_portfolio';
    $dbUser = 'root';
    $dbPass = '';

}

// =====================================================
// DATABASE CONNECTION
// =====================================================

try {

    if (!$dbHost || !$dbName || !$dbUser || $dbPass === false) {
        throw new RuntimeException(
            'Database environment variables are missing.'
        );
    }

    $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::ATTR_TIMEOUT => 10
    ];

    // TiDB Cloud TLS
    if ($isVercel) {

        $caFile = __DIR__ . '/tidb-ca.pem';

        if (!is_file($caFile)) {
            throw new RuntimeException(
                'TiDB Cloud CA certificate not found.'
            );
        }

        $options[PDO::MYSQL_ATTR_SSL_CA] = $caFile;
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }

    $pdo = new PDO(
        $dsn,
        $dbUser,
        $dbPass,
        $options
    );

} catch (Throwable $e) {

    error_log('Database connection error: ' . $e->getMessage());

    http_response_code(500);
    exit('Database connection failed.');

}

// =====================================================
// WEBSITE CONFIGURATION
// =====================================================

define('SITE_NAME', 'MD Rakib Hasan');

define(
    'BASE_URL',
    $isVercel ? '/' : '/rakib-portfolio/'
);

?>
