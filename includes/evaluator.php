<?php
// ─── Safe math expression evaluator ───
// Handles: +, -, *, / with operator precedence
// Future: extend with scientific functions (sin, cos, sqrt, etc.)

function safeCalculate(string $expr): string {
    $expr = str_replace(['×', '÷'], ['*', '/'], $expr);
    $expr = trim($expr);

    if (!preg_match('/^[\d\+\-\*\/\.\s]+$/', $expr)) {
        return 'Error';
    }

    preg_match_all('/(\d+\.?\d*|\+|\-|\*|\/)/', $expr, $matches);
    $tokens = $matches[0];

    if (empty($tokens)) return 'Error';

    $numbers = [];
    $ops = [];

    $numbers[] = floatval(array_shift($tokens));
    while (!empty($tokens)) {
        $op = array_shift($tokens);
        if (empty($tokens)) return 'Error';
        $num = floatval(array_shift($tokens));
        $ops[] = $op;
        $numbers[] = $num;
    }

    // First pass: multiply and divide (left to right)
    for ($i = 0; $i < count($ops); $i++) {
        if ($ops[$i] === '*' || $ops[$i] === '/') {
            if ($ops[$i] === '/' && $numbers[$i + 1] == 0) return 'Error';
            $val = ($ops[$i] === '*')
                ? $numbers[$i] * $numbers[$i + 1]
                : $numbers[$i] / $numbers[$i + 1];
            $numbers[$i] = $val;
            array_splice($numbers, $i + 1, 1);
            array_splice($ops, $i, 1);
            $i--;
        }
    }

    // Second pass: add and subtract (left to right)
    $result = $numbers[0];
    for ($i = 0; $i < count($ops); $i++) {
        $result = ($ops[$i] === '+')
            ? $result + $numbers[$i + 1]
            : $result - $numbers[$i + 1];
    }

    if (floor($result) == $result && abs($result) < 1e15) {
        return (string)(int)$result;
    }
    return rtrim(rtrim(number_format($result, 10, '.', ''), '0'), '.');
}
