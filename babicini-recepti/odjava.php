<?php
require __DIR__ . '/povezava.php';
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
