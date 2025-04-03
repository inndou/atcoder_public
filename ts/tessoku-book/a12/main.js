function mainTessokuA12() {
    var stdin = require('fs').readFileSync('/dev/stdin', 'utf8');
    var stdins = stdin.split("\n");
    var _a = stdins[0].split(" ").map(Number), n = _a[0], k = _a[1];
    var as = stdins[1].split(" ").map(Number);
    var ok = 0;
    var ng = Math.pow(10, 9) + 1;
    while (ng - ok > 1) {
        var mid = Math.floor((ng + ok) / 2);
        if (count(mid, as) <= k) {
            ok = mid;
        }
        else {
            ng = mid;
        }
    }
    console.log(ok);
}
function count(t, as) {
    var value = 0;
    for (var _i = 0, as_1 = as; _i < as_1.length; _i++) {
        var a = as_1[_i];
        value += Math.floor(t / a);
    }
    return value;
}
mainTessokuA12();
//# sourceMappingURL=main.js.map