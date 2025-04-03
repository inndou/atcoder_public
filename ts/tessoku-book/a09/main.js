function mainTessokuA09() {
    var stdin = require('fs').readFileSync("/dev/stdin", "utf-8");
    var stdins = stdin.split("\n");
    var _a = stdins[0].split(" ").map(Number), h = _a[0], w = _a[1], n = _a[2];
    // imosの作成
    var dists = Array.from({ length: h + 1 }, function () { return Array(w + 1).fill(0); });
    for (var i = 0; i < n; i++) {
        var _b = stdins[i + 1].split(" ").map(Number), a = _b[0], b = _b[1], c = _b[2], d = _b[3];
        dists[a][b]++;
        dists[c][d]--;
    }
    console.log(dists);
    for (var i = 1; i <= h; i++) {
        for (var j = 1; j <= w; j++) {
            dists[i][j] += dists[i][j - 1] + dists[i - 1][j] + dists[i - 1][j - 1];
        }
        console.log(dists[i].join(" "));
    }
}
mainTessokuA09();
//# sourceMappingURL=main.js.map