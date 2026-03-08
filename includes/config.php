<?php
// Session configuration for preview browser compatibility
ini_set('session.cookie_httponly', 0);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.cookie_path', '/');
ini_set('session.cookie_samesite', 'None');
session_start();

define('APP_NAME', 'Students Result Management System');
define('APP_URL', 'http://localhost:8080');
define('BASE_PATH', '/academic-result-system/');
?>
