var mainTessokuA23 = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    //	const n = Number(stdins[0]);
    var _a = stdins[0].split(" ").map(Number), n = _a[0], m = _a[1];
    //	const as = stdins[0].split(" ");
    var as = [];
    for (var i = 0; i < m; i++) {
        as.push(stdins[i + 1].split(" ").map(Number));
    }
    var dps = Array.from({ length: m + 1 }, function () { return Array((1 << n) + 1).fill(Number.MAX_SAFE_INTEGER); });
    dps[0][0] = 0;
    for (var i = 1; i <= m; i++) {
        var additional_bit = parseInt([i].join(""), 2);
        for (var j = 0; j <= (1 << n); j++) { // 元
            if (dps[i - 1][j] === Number.MAX_SAFE_INTEGER) {
                continue;
            }
            // 追加あり
            dps[i][j | additional_bit] = Math.min(dps[i][j | additional_bit], dps[i - 1][j] + 1);
            // 追加なし
            dps[i][j] = Math.min(dps[i][j], dps[i - 1][j]);
        }
    }
    console.log(dps);
    console.log(dps[n][(1 << n) + 1]);
};
mainTessokuA23();
//# sourceMappingURL=main.js.map