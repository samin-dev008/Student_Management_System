<?php
require_once __DIR__ . '/classes/SessionManager.php';
SessionManager::logout();
header('Location: login.php');
exit;
?>