<?php
require_once __DIR__ . '/includes/bootstrap.php';

session_destroy();
header('Location: index.php?message=' . urlencode('Session cleared. You are now browsing as Student.'));
exit;
