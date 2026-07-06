<?php
require_once __DIR__ . '/../includes/auth.php';
init_session();
require_admin();

$queryString = $_SERVER['QUERY_STRING'] ?? '';
header('Location: index.php' . ($queryString ? '?' . $queryString : ''));
exit;
