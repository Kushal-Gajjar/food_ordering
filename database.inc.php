<?php
date_default_timezone_set('Asia/Kolkata');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $dbUser = getenv('FOOD_DB_USER');
    $dbPassword = getenv('FOOD_DB_PASSWORD');
    if (!$dbUser || $dbPassword === false || $dbPassword === '') {
        throw new RuntimeException('Missing database settings');
    }
    $con = new mysqli(
        getenv('FOOD_DB_HOST') ?: '127.0.0.1',
        $dbUser, $dbPassword,
        getenv('FOOD_DB_NAME') ?: 'online_food',
        (int)(getenv('FOOD_DB_PORT') ?: 3306)
    );
    $con->set_charset('utf8mb4');
} catch (Throwable $e) {
    http_response_code(503);
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Check FOOD_DB_* settings and database availability.\n");
        exit(1);
    }
    exit('Database unavailable. Check server configuration.');
} finally {
    unset($dbUser, $dbPassword);
}
