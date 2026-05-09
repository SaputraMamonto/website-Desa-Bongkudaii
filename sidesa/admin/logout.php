<?php
require_once __DIR__ . '/../includes/fungsi.php';
session_destroy();
header('Location: login.php');
exit;
