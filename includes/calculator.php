<?php
// ─── Calculator state management ───
// Handles session state and button processing

require_once __DIR__ . '/evaluator.php';

function initCalculatorState(): void {
    if (!isset($_SESSION['display'])) {
        $_SESSION['display'] = '0';
        $_SESSION['expression'] = '';
        $_SESSION['result'] = '';
        $_SESSION['new_number'] = true;
    }
}

function processButton(string $btn): void {
    switch ($btn) {
        case 'AC':
            $_SESSION['display'] = '0';
            $_SESSION['expression'] = '';
            $_SESSION['result'] = '';
            $_SESSION['new_number'] = true;
            break;

        case 'C':
            $d = $_SESSION['display'];
            $_SESSION['display'] = (strlen($d) > 1) ? substr($d, 0, -1) : '0';
            break;

        case '+':
        case '-':
        case '×':
        case '÷':
            $_SESSION['expression'] .= $_SESSION['display'] . ' ' . $btn . ' ';
            $_SESSION['display'] = '0';
            $_SESSION['new_number'] = true;
            $_SESSION['result'] = '';
            break;

        case '=':
            $expr = $_SESSION['expression'] . $_SESSION['display'];
            $answer = safeCalculate($expr);
            $_SESSION['result'] = $expr . ' =';
            $_SESSION['display'] = $answer;
            $_SESSION['expression'] = '';
            $_SESSION['new_number'] = true;
            break;

        case '.':
            if (strpos($_SESSION['display'], '.') === false) {
                if ($_SESSION['new_number']) {
                    $_SESSION['display'] = '0.';
                    $_SESSION['new_number'] = false;
                } else {
                    $_SESSION['display'] .= '.';
                }
            }
            break;

        default: // Numbers 0-9
            if ($_SESSION['new_number']) {
                $_SESSION['display'] = $btn;
                $_SESSION['new_number'] = false;
            } else {
                $_SESSION['display'] = ($_SESSION['display'] === '0') ? $btn : $_SESSION['display'] . $btn;
            }
            break;
    }
}
