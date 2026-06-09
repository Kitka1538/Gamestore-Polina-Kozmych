<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/init.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['ok' => false, 'message' => 'Method not allowed'], 405);
}

$required = ['name', 'email', 'subject', 'message'];
foreach ($required as $key) {
    if (trim((string)($_POST[$key] ?? '')) === '') {
        jsonResponse(['ok' => false, 'message' => 'Uzupełnij wszystkie pola.'], 422);
    }
}

jsonResponse(['ok' => true, 'message' => 'Wiadomość wysłana (demo).']);

