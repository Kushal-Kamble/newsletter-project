<?php
// config.php -- update DB credentials and base url
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';            // set your DB password
$DB_NAME = 'newsletter_db';
$BASE_URL = 'http://localhost/newsletter-project'; // update to your dev URL (no trailing slash)

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die("DB connection failed: " . mysqli_connect_error());
}
