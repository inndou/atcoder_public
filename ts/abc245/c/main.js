var mainAbc245c = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var _a = stdins[0].trim().split(" ").map(function (x) { return parseInt(x); }), n = _a[0], k = _a[1];
    var as = stdins[1].trim().split(" ").map(function (x) { return parseInt(x); });
    var bs = stdins[2].trim().split(" ").map(function (x) { return parseInt(x); });
    var dps = Array.from({ length: n }, function () { return Array(2).fill(false); });
    dps[0][0] = true;
    dps[0][1] = true;
    for (var i = 1; i < n; i++) {
        for (var j = 0; j < 2; j++) {
            var value = void 0;
            if (j == 0) {
                value = as[i];
            }
            else {
                value = bs[i];
            }
            if (dps[i - 1][0] === true && Math.abs(as[i - 1] - value) <= k) {
                dps[i - 1][j] = true;
            }
            else if (dps[i - 1][1] === true && Math.abs(bs[i - 1] - value) <= k) {
                dps[i - 1][j] = true;
            }
        }
    }
    console.log(dps);
};
mainAbc245c();
//# sourceMappingURL=main.js.map