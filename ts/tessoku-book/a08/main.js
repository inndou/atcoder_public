function mainTessokuA08() {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf-8");
    var stdins = stdin.split("\n");
    var _a = stdins[0].split(" ").map(Number), h = _a[0], w = _a[1];
    var xs = [];
    for (var i = 0; i < h; i++) {
        xs.push(stdins[i + 1].trim().split(" ").map(Number));
    }
    console.log(xs);
    var dists = Array.from({ length: h + 1 }, function () { return Array(w + 1).fill(0); });
    for (var i = 1; i < h + 1; i++) {
        for (var j = 1; j < w + 1; j++) {
            dists[i][j] = dists[i][j - 1] + xs[i - 1][j - 1];
        }
    }
    for (var j = 1; j < w + 1; j++) {
        for (var i = 1; i < h + 1; i++) {
            dists[i][j] = dists[i][j] + dists[i - 1][j];
        }
    }
    console.log(dists);
    var q = Number(stdins[h + 1]);
    for (var i = 0; i < q; i++) {
        var _b = stdins[i + h + 2].split(" ").map(Number), a = _b[0], b = _b[1], c = _b[2], d = _b[3];
        console.log(dists[c][d] - dists[c - 1][b] - dists[a][d - 1] + dists[a - 1][b - 1]);
    }
}
mainTessokuA08();
//# sourceMappingURL=main.js.map