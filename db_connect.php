<?php
// db_connect.php

$host = "127.0.0.1";
$user = "root";
$pass = "";
$dbname = "Comp440SocialNetworkWebsite";

$host = getenv('SOCIAL_DB_HOST') ?: $host;
$user = getenv('SOCIAL_DB_USER') ?: $user;
$runtimePassword = getenv('SOCIAL_DB_PASSWORD');
$pass = $runtimePassword === false ? $pass : $runtimePassword;
$dbname = getenv('SOCIAL_DB_NAME') ?: $dbname;
$port = getenv('SOCIAL_DB_PORT');

// Enable mysqli exceptions
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $UserDBConnect = new mysqli($host, $user, $pass, $dbname, $port === false ? null : (int) $port);
    $UserDBConnect->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log("DB connect error: " . $e->getMessage()); //logged to C:\wamp64\logs\php_error.txt
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Database connection error\n");
        exit(1);
    }
    http_response_code(503);
    exit('Database connection error');
}
?>
