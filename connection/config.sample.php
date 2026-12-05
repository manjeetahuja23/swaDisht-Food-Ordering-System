<?php

/**
 * Sample settings. No real secrets.
 *
 * Copy this file to config.php and edit it for your machine:
 *     cp connection/config.sample.php connection/config.php
 *
 * config.php is listed in .gitignore. If you do not create it,
 * connection/connect.php uses the environment variables named below,
 * then the defaults in this file.
 *
 * Database name onlin_rest matches SQL/online_rest.sql.
 * A typical local MySQL or MariaDB install (XAMPP) uses user root
 * and an empty password.
 *
 * PayPal keys are optional. Cash on delivery works with them left blank.
 * Put sandbox REST credentials here only on your machine, not in git.
 */

return array(
    'db' => array(
        'host' => 'localhost',       // DB_HOST
        'username' => 'root',        // DB_USER
        'password' => '',            // DB_PASSWORD
        'name' => 'onlin_rest',      // DB_NAME
    ),
    'paypal' => array(
        'api_endpoint' => 'https://api.sandbox.paypal.com/v1/', // PAYPAL_API_ENDPOINT
        'client_id' => '',            // PAYPAL_CLIENT_ID
        'client_secret' => '',        // PAYPAL_CLIENT_SECRET
        'return_url' => 'http://localhost/swaDisht-Food-Ordering-System/success.php',   // PAYPAL_RETURN_URL
        'cancel_url' => 'http://localhost/swaDisht-Food-Ordering-System/checkout.php',  // PAYPAL_CANCEL_URL
    ),
);
