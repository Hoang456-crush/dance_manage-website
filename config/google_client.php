<?php
// This file initializes the Google Client for OAuth.
// It assumes GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, and GOOGLE_REDIRECT_URI are defined
// (e.g., in config/database.php, which should be included before this file).

// Ensure the Composer autoloader is loaded if this file is included directly.
// In the current project structure, google_auth.php loads it first.
if (!class_exists('Google_Client')) {
    $autoloadPath = __DIR__ . '/../vendor/autoload.php';
    if (!file_exists($autoloadPath)) {
        die('Google API client is not installed. Please run: composer require google/apiclient');
    }
    require_once $autoloadPath;
}

$client = new Google_Client();
$client->setClientId(GOOGLE_CLIENT_ID);
$client->setClientSecret(GOOGLE_CLIENT_SECRET);
$client->setRedirectUri(GOOGLE_REDIRECT_URI);
$client->addScope('email');
$client->addScope('profile');

// The $client object is now available for use by the including script.