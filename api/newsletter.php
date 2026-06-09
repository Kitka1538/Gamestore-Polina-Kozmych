<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'message' => 'Method not allowed'], 405);
}

$email = trim((string)($_POST['email'] ?? ''));
if ($email === '') {
    jsonResponse(['ok' => false, 'message' => 'Podaj e-mail.'], 422);
}

jsonResponse(['ok' => true, 'message' => 'Zapisano do newslettera (demo).']);

