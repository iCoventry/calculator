// ─── Keyboard input handler ───
// Uses AJAX for instant response (no page reload)
// Maps physical keyboard keys to calculator buttons

document.addEventListener('keydown', function (e) {
    var keyMap = {
        '0': '0', '1': '1', '2': '2', '3': '3', '4': '4',
        '5': '5', '6': '6', '7': '7', '8': '8', '9': '9',
        '.': '.', '+': '+', '-': '-',
        '*': '×', '/': '÷',
        'Enter': '=', '=': '=',
        'Backspace': 'C',
        'Escape': 'AC',
        'Delete': 'AC',
    };

    var value = keyMap[e.key];
    if (!value) return;

    e.preventDefault();

    // Visual feedback on the matching button
    var btn = document.querySelector('button[data-key="' + value + '"]');
    if (btn) {
        btn.classList.add('scale-95');
        setTimeout(function () { btn.classList.remove('scale-95'); }, 100);
    }

    // AJAX POST — no page reload
    fetch('ajax/process.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'btn=' + encodeURIComponent(value),
    })
    .then(function (res) { return res.json(); })
    .then(function (data) {
        // Update display without reload
        var displayEl = document.getElementById('calc-display');
        var exprEl = document.getElementById('calc-expression');

        if (displayEl) displayEl.textContent = data.display;

        if (exprEl) {
            if (data.result) {
                exprEl.textContent = data.result;
            } else if (data.expression) {
                exprEl.textContent = data.expression;
            } else {
                exprEl.innerHTML = '&nbsp;';
            }
        }
    });
});
