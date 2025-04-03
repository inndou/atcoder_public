var mainAbc190c = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var _a = stdins[0].split(" ").map(Number), n = _a[0], m = _a[1];
    var abs = [];
    for (var i = 1; i <= m; i++) {
        var _b = stdins[i].split(" ").map(Number), a = _b[0], b = _b[1];
        abs.push([a, b]);
    }
    var k = Number(stdins[m + 1]);
    var cds = [];
    var count = 0;
    for (var i = 2 + m; i <= 1 + m + k; i++) {
        var _c = stdins[i].split(" ").map(Number), c = _c[0], d = _c[1];
        cds[count] = [c, d];
        count++;
    }
    var ansMax = Number.MIN_SAFE_INTEGER;
    for (var i = 0; i < k << i; i++) {
        var ans = 0;
        var ballInDishes = Array(n).fill(false);
        // ボール置き
        for (var key in cds) {
            var _d = cds[key], c = _d[0], d = _d[1];
            // ビットの条件
            if (((i >> Number(key)) & 1) === 1) {
                ballInDishes[d - 1] = true;
            }
            else {
                ballInDishes[c - 1] = true;
            }
        }
        // 条件判定
        for (var _i = 0, abs_1 = abs; _i < abs_1.length; _i++) {
            var ab_values = abs_1[_i];
            var a = ab_values[0], b = ab_values[1];
            if (ballInDishes[a - 1] === true && ballInDishes[b - 1] === true) {
                ans++;
            }
        }
        ansMax = Math.max(ansMax, ans);
    }
    console.log(ansMax);
};
mainAbc190c();
//# sourceMappingURL=main.js.map