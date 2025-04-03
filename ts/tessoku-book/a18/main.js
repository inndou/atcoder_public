var mainTessokuA18 = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    //	const n = Number(stdins[0]);
    var _a = stdins[0].split(" ").map(Number), n = _a[0], s = _a[1];
    var as = stdins[1].split(" ").map(Number);
    //	let as = [];
    //	for(let i = 0; i < n; i++) {
    //		as.push(stdins[0].split(" "));
    //	}
    var dists = Array.from({ length: n + 1 }, function () { return Array(10000 * n + 1).fill(false); });
    dists[0][0] = true;
    for (var i = 1; i <= n; i++) {
        for (var j = 0; j < 10000 * n; j++) {
            if (dists[i - 1][j] === true) {
                // 追加あり
                dists[i][j + as[i - 1]] = true;
                // 追加なし
                dists[i][j] = true;
            }
        }
    }
    var hoge = '';
};
mainTessokuA18();
//# sourceMappingURL=main.js.map