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

        <?php include __DIR__ . '/theme-bar.php'; ?>
        <?php include __DIR__ . '/display.php'; ?>
        <?php include __DIR__ . '/buttons.php'; ?>

    </div>

    <script src="assets/keyboard.js"></script>
</body>
</html>
