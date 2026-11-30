<?php
require_once __DIR__ . '/../../app/lib/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /');
    exit;
}

$_SESSION = [];
session_destroy();
header('Location: /login.php');
exit;