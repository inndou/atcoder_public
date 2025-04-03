var mainTessokuA19 = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    //	const n = Number(stdins[0]);
    var _a = stdins[0].split(" ").map(Number), n = _a[0], w_max = _a[1];
    //	const as = stdins[0].split(" ");
    var wvs = [];
    for (var i = 1; i <= n; i++) {
        wvs.push(stdins[i].split(" ").map(Number));
    }
    var dps = Array.from({ length: n + 1 }, function () { return Array(w_max + 1).fill(Number.MIN_SAFE_INTEGER); });
    dps[0][0] = 0;
    for (var i = 0; i < n; i++) {
        var _b = wvs[i], w = _b[0], v = _b[1];
        for (var j = 0; j <= w_max; j++) {
            if (j + w <= w_max && dps[i][j] >= 0) {
                // 追加あり
                dps[i + 1][j + w] = Math.max(dps[i][j] + v, dps[i + 1][j + w]);
            }
            // 追加なし
            dps[i + 1][j] = Math.max(dps[i][j], dps[i + 1][j]);
        }
    }
    var hoge = '';
};
mainTessokuA19();
//# sourceMappingURL=main.js.map