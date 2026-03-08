<?php
require_once 'includes/auth.php';
logout();
header('Location: ' . BASE_PATH . 'index.php');
exit;
?>
