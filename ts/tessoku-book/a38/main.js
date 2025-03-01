var mainTessokuA38 = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    //	const n = Number(stdins[0]);
    var _a = stdins[0].split(" ").map(Number), d = _a[0], n = _a[1];
    //	const as = stdins[0].split(" ");
    //	let as = [];
    var dists = Array(d).fill(0);
    for (var i = 0; i < n; i++) {
        var _b = stdins[i + 1].split(" ").map(Number), l = _b[0], r = _b[1], h = _b[2];
        for (var j = 1; j <= d; j++) {
            if (j >= l && j <= r) {
                dists[j - 1] = Math.min(dists[j - 1], h);
            }
        }
    }
    var ans = 0;
    for (var i = 0; i < d; i++) {
        ans += dists[i];
    }
    console.log(ans);
};
mainTessokuA38();
//# sourceMappingURL=main.js.map