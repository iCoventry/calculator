<?php
// ─── AJAX endpoint for keyboard input ───
// Returns JSON with updated display state (no page reload)

session_start();

require_once __DIR__ . '/../includes/calculator.php';

header('Content-Type: application/json');

initCalculatorState();

if (isset($_POST['btn'])) {
    processButton($_POST['btn']);
}

echo json_encode([
    'display'    => $_SESSION['display'],
    'expression' => $_SESSION['expression'],
    'result'     => $_SESSION['result'],
]);
