<?php

/**
 * Database connection for the storefront and the admin panel.
 *
 * Order of precedence:
 * 1. connection/config.php (copy connection/config.sample.php)
 * 2. Environment variables DB_HOST, DB_USER, DB_PASSWORD, DB_NAME
 *    and, for PayPal, PAYPAL_API_ENDPOINT, PAYPAL_CLIENT_ID,
 *    PAYPAL_CLIENT_SECRET, PAYPAL_RETURN_URL, PAYPAL_CANCEL_URL
 * 3. Local defaults: localhost, user root, empty password, database onlin_rest
 */

function swadisht_env($name, $default)
{
    $value = getenv($name);
    if ($value === false || $value === '') {
        return $default;
    }
    return $value;
}

$configFile = __DIR__ . '/config.php';
if (is_file($configFile)) {
    $appConfig = require $configFile;
} else {
    $appConfig = array(
        'db' => array(
            'host' => swadisht_env('DB_HOST', 'localhost'),
            'username' => swadisht_env('DB_USER', 'root'),
            'password' => swadisht_env('DB_PASSWORD', ''),
            'name' => swadisht_env('DB_NAME', 'onlin_rest'),
        ),
        'paypal' => array(
            'api_endpoint' => swadisht_env('PAYPAL_API_ENDPOINT', 'https://api.sandbox.paypal.com/v1/'),
            'client_id' => swadisht_env('PAYPAL_CLIENT_ID', ''),
            'client_secret' => swadisht_env('PAYPAL_CLIENT_SECRET', ''),
            'return_url' => swadisht_env('PAYPAL_RETURN_URL', ''),
            'cancel_url' => swadisht_env('PAYPAL_CANCEL_URL', ''),
        ),
    );
}

if (!isset($appConfig['db']) || !is_array($appConfig['db'])) {
    die('Database configuration is missing. Copy connection/config.sample.php to connection/config.php.');
}

$servername = $appConfig['db']['host'];
$username = $appConfig['db']['username'];
$password = $appConfig['db']['password'];
$dbname = $appConfig['db']['name'];

$db = mysqli_connect($servername, $username, $password, $dbname);
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

?>
