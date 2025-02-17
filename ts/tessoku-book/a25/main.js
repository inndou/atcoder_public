var mainTessokuA25 = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    //	const n = Number(stdins[0]);
    var _a = stdins[0].split(" ").map(Number), h = _a[0], w = _a[1];
    //	const as = stdins[0].split(" ");
    var cs = [];
    for (var i = 0; i < h; i++) {
        cs.push(stdins[i + 1].split(""));
    }
    var dps = Array.from({ length: h }, function () { return Array(w).fill(0); });
    // dps[0][0] = 1;
    for (var i = 0; i < h; i++) {
        for (var j = 0; j < w; j++) {
            if (cs[i][j] === "#") {
                dps[i][j] = 0;
            }
            if (i === 0 && j === 0) {
                dps[i][j] = 1;
            }
            else if (i === 0) {
                dps[i][j] = dps[i][j - 1];
            }
            else if (j === 0) {
                dps[i][j] = dps[i - 1][j];
            }
            else {
                dps[i][j] = dps[i - 1][j] + dps[i][j - 1];
            }
        }
    }
    console.log(dps[h - 1][w - 1]);
};
mainTessokuA25();
//# sourceMappingURL=main.js.map