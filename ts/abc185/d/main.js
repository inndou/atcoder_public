var mainAbc185d = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var _a = stdins[0].split(" ").map(function (x) { return parseInt(x); }), n = _a[0], m = _a[1];
    var as = stdins[1].split(" ").map(function (x) { return parseInt(x); });
    // 並び替え
    as.sort(function (x, y) { return x - y; });
    // 幅の最小値を求める
    var length_min = Number.MAX_SAFE_INTEGER;
    var a_prev = 0;
    for (var _i = 0, as_1 = as; _i < as_1.length; _i++) {
        var a = as_1[_i];
        length_min = Math.min(length_min, a - 1 - a_prev);
        a_prev = a;
    }
    var ans = 0;
    a_prev = 0;
    for (var _b = 0, as_2 = as; _b < as_2.length; _b++) {
        var a = as_2[_b];
        if (Math.floor((a - 1 - a_prev) % length_min) == 0) {
            ans += Math.floor((a - 1 - a_prev) / length_min);
        }
        else {
            ans += Math.floor((a - 1 - a_prev) / length_min) + 1;
        }
        a_prev = a;
    }
    if (Math.floor((n - a_prev) % length_min) == 0) {
        ans += Math.floor((n - a_prev) / length_min);
    }
    else {
        ans += Math.floor((n - 1 - a_prev) / length_min) + 1;
    }
    console.log(ans);
};
mainAbc185d();
//# sourceMappingURL=main.js.map