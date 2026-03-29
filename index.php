<?php
session_start();

require_once __DIR__ . '/includes/calculator.php';

// ─── Load themes ───
$themes = require __DIR__ . '/config/themes.php';

// ─── Process POST and redirect (PRG pattern) ───
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['theme'])) {
        $_SESSION['theme'] = $_POST['theme'];
    }
    initCalculatorState();
    if (isset($_POST['btn'])) {
        processButton($_POST['btn']);
    }
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// ─── GET: prepare state and render ───
initCalculatorState();

$theme      = $_SESSION['theme'] ?? 'default';
$display    = $_SESSION['display'];
$result_expr = $_SESSION['result'];
$t          = $themes[$theme];

require __DIR__ . '/views/layout.php';
