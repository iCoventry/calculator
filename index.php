<?php
session_start();

// ─── Safe expression evaluator ───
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

// ─── Process POST and redirect (PRG pattern) ───
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Theme handling
    if (isset($_POST['theme'])) {
        $_SESSION['theme'] = $_POST['theme'];
    }

    // Calculator state init
    if (!isset($_SESSION['display'])) {
        $_SESSION['display'] = '0';
        $_SESSION['expression'] = '';
        $_SESSION['result'] = '';
        $_SESSION['new_number'] = true;
    }

    // Process button press
    if (isset($_POST['btn'])) {
        $btn = $_POST['btn'];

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

    // Redirect to prevent re-submission on refresh
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// ─── Calculator state init (for GET requests) ───
if (!isset($_SESSION['display'])) {
    $_SESSION['display'] = '0';
    $_SESSION['expression'] = '';
    $_SESSION['result'] = '';
    $_SESSION['new_number'] = true;
}

$theme = $_SESSION['theme'] ?? 'default';
$display = $_SESSION['display'];
$result_expr = $_SESSION['result'];

// ─── Theme definitions (Tailwind classes) ───
$themes = [
    'default' => [
        'name'       => 'Classic',
        'icon'       => '🖩',
        'bg'         => 'from-gray-800 to-gray-900',
        'body'       => 'bg-gray-900 border border-gray-700',
        'display_bg' => 'bg-gray-800',
        'display_tx' => 'text-green-400',
        'expr_tx'    => 'text-gray-500',
        'num_btn'    => 'bg-gray-700 hover:bg-gray-600 text-white',
        'op_btn'     => 'bg-amber-500 hover:bg-amber-400 text-white',
        'fn_btn'     => 'bg-gray-600 hover:bg-gray-500 text-white',
        'eq_btn'     => 'bg-amber-600 hover:bg-amber-500 text-white',
        'theme_bar'  => 'bg-gray-800',
        'selector'   => 'bg-gray-700 text-gray-300 hover:bg-gray-600',
        'active'     => 'bg-amber-500 text-white',
        'shadow'     => 'shadow-2xl shadow-black/50',
        'radius'     => 'rounded-2xl',
        'btn_radius' => 'rounded-xl',
        'font'       => '',
    ],
    'girls' => [
        'name'       => 'Girls',
        'icon'       => '🌸',
        'bg'         => 'from-pink-200 to-purple-300',
        'body'       => 'bg-white/80 border border-pink-200 backdrop-blur-sm',
        'display_bg' => 'bg-pink-50',
        'display_tx' => 'text-pink-700',
        'expr_tx'    => 'text-pink-400',
        'num_btn'    => 'bg-pink-100 hover:bg-pink-200 text-pink-800',
        'op_btn'     => 'bg-purple-400 hover:bg-purple-300 text-white',
        'fn_btn'     => 'bg-pink-200 hover:bg-pink-300 text-pink-700',
        'eq_btn'     => 'bg-rose-400 hover:bg-rose-300 text-white',
        'theme_bar'  => 'bg-pink-50',
        'selector'   => 'bg-pink-100 text-pink-600 hover:bg-pink-200',
        'active'     => 'bg-rose-400 text-white',
        'shadow'     => 'shadow-2xl shadow-pink-300/50',
        'radius'     => 'rounded-3xl',
        'btn_radius' => 'rounded-2xl',
        'font'       => '',
    ],
    'boys' => [
        'name'       => 'Boys',
        'icon'       => '🚀',
        'bg'         => 'from-slate-900 to-blue-950',
        'body'       => 'bg-slate-900 border border-blue-500/30',
        'display_bg' => 'bg-slate-800',
        'display_tx' => 'text-cyan-400',
        'expr_tx'    => 'text-blue-500',
        'num_btn'    => 'bg-slate-700 hover:bg-slate-600 text-blue-100',
        'op_btn'     => 'bg-blue-600 hover:bg-blue-500 text-white',
        'fn_btn'     => 'bg-slate-600 hover:bg-slate-500 text-blue-200',
        'eq_btn'     => 'bg-cyan-500 hover:bg-cyan-400 text-slate-900 font-bold',
        'theme_bar'  => 'bg-slate-800',
        'selector'   => 'bg-slate-700 text-blue-300 hover:bg-slate-600',
        'active'     => 'bg-cyan-500 text-slate-900',
        'shadow'     => 'shadow-2xl shadow-blue-500/20',
        'radius'     => 'rounded-xl',
        'btn_radius' => 'rounded-lg',
        'font'       => '',
    ],
    'kids' => [
        'name'       => 'Kids',
        'icon'       => '🎈',
        'bg'         => 'from-yellow-200 to-orange-200',
        'body'       => 'bg-white border-4 border-yellow-400',
        'display_bg' => 'bg-yellow-50',
        'display_tx' => 'text-orange-600',
        'expr_tx'    => 'text-orange-400',
        'num_btn'    => 'bg-yellow-300 hover:bg-yellow-400 text-yellow-900 font-bold text-xl',
        'op_btn'     => 'bg-red-400 hover:bg-red-300 text-white font-bold text-xl',
        'fn_btn'     => 'bg-green-300 hover:bg-green-400 text-green-900 font-bold',
        'eq_btn'     => 'bg-orange-400 hover:bg-orange-300 text-white font-bold text-xl',
        'theme_bar'  => 'bg-yellow-100',
        'selector'   => 'bg-yellow-200 text-yellow-800 hover:bg-yellow-300',
        'active'     => 'bg-orange-400 text-white',
        'shadow'     => 'shadow-2xl shadow-orange-300/50',
        'radius'     => 'rounded-[2rem]',
        'btn_radius' => 'rounded-full',
        'font'       => '',
    ],
    'cartoon' => [
        'name'       => 'Cartoon',
        'icon'       => '🎮',
        'bg'         => 'from-violet-300 to-fuchsia-300',
        'body'       => 'bg-yellow-100 border-4 border-black',
        'display_bg' => 'bg-white border-b-4 border-black',
        'display_tx' => 'text-black',
        'expr_tx'    => 'text-gray-500',
        'num_btn'    => 'bg-sky-300 hover:bg-sky-200 text-black border-2 border-black hover:-translate-y-0.5 font-bold',
        'op_btn'     => 'bg-red-400 hover:bg-red-300 text-black border-2 border-black hover:-translate-y-0.5 font-bold',
        'fn_btn'     => 'bg-lime-300 hover:bg-lime-200 text-black border-2 border-black hover:-translate-y-0.5 font-bold',
        'eq_btn'     => 'bg-yellow-300 hover:bg-yellow-200 text-black border-2 border-black hover:-translate-y-0.5 font-bold',
        'theme_bar'  => 'bg-yellow-200 border-b-4 border-black',
        'selector'   => 'bg-fuchsia-200 text-black border-2 border-black hover:bg-fuchsia-300',
        'active'     => 'bg-fuchsia-500 text-white border-2 border-black',
        'shadow'     => 'shadow-[8px_8px_0px_0px_rgba(0,0,0,1)]',
        'radius'     => 'rounded-xl',
        'btn_radius' => 'rounded-lg',
        'font'       => 'font-mono',
    ],
];

$t = $themes[$theme];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator — <?= htmlspecialchars($t['name']) ?> Skin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        button { transition: all 0.15s ease; }
        button:active { transform: scale(0.95); }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br <?= $t['bg'] ?> flex items-center justify-center p-4 <?= $t['font'] ?>">

    <div class="w-80 <?= $t['body'] ?> <?= $t['radius'] ?> <?= $t['shadow'] ?> overflow-hidden">

        <!-- ─── Theme Selector ─── -->
        <div class="<?= $t['theme_bar'] ?> p-3 flex gap-2 justify-center flex-wrap">
            <?php foreach ($themes as $key => $th): ?>
                <form method="post" class="inline">
                    <button
                        type="submit"
                        name="theme"
                        value="<?= $key ?>"
                        class="px-3 py-1 text-xs rounded-full transition-all
                            <?= ($theme === $key) ? $t['active'] : $t['selector'] ?>"
                    >
                        <?= $th['icon'] ?> <?= $th['name'] ?>
                    </button>
                </form>
            <?php endforeach; ?>
        </div>

        <!-- ─── Display ─── -->
        <div class="<?= $t['display_bg'] ?> p-4">
            <?php if ($result_expr): ?>
                <div class="text-right text-sm truncate <?= $t['expr_tx'] ?> mb-1">
                    <?= htmlspecialchars($result_expr) ?>
                </div>
            <?php else: ?>
                <div class="text-right text-sm truncate <?= $t['expr_tx'] ?> mb-1">
                    <?= $_SESSION['expression'] ? htmlspecialchars($_SESSION['expression']) : '&nbsp;' ?>
                </div>
            <?php endif; ?>
            <div class="text-right text-4xl font-light truncate <?= $t['display_tx'] ?>">
                <?= htmlspecialchars($display) ?>
            </div>
        </div>

        <!-- ─── Buttons ─── -->
        <form method="post" class="p-3">
            <div class="grid grid-cols-4 gap-2">
                <?php
                $buttons = [
                    ['AC', 'fn'], ['C', 'fn'],  ['⌫', 'fn'],  ['÷', 'op'],
                    ['7', 'num'], ['8', 'num'], ['9', 'num'], ['×', 'op'],
                    ['4', 'num'], ['5', 'num'], ['6', 'num'], ['-', 'op'],
                    ['1', 'num'], ['2', 'num'], ['3', 'num'], ['+', 'op'],
                    ['0', 'num', 'col-span-2'], ['.', 'num'], ['=', 'eq'],
                ];

                foreach ($buttons as $b):
                    $label = $b[0];
                    $type = $b[1];
                    $extra = $b[2] ?? '';

                    $btnValue = ($label === '⌫') ? 'C' : $label;

                    $style = match($type) {
                        'num' => $t['num_btn'],
                        'op'  => $t['op_btn'],
                        'fn'  => $t['fn_btn'],
                        'eq'  => $t['eq_btn'],
                    };
                ?>
                    <button
                        type="submit"
                        name="btn"
                        value="<?= htmlspecialchars($btnValue) ?>"
                        class="h-14 <?= $style ?> <?= $t['btn_radius'] ?> text-lg transition-all <?= $extra ?>"
                    >
                        <?= htmlspecialchars($label) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </form>

    </div>

</body>
</html>
