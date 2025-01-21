var mainTessokuA03 = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var _a = stdins[0].split(" ").map(Number), n = _a[0], k = _a[1];
    var ps = stdins[1].split(" ").map(function (x) { return parseInt(x); });
    var qs = stdins[2].split(" ").map(Number);
    for (var i = 0; i < n; i++) {
        for (var j = 0; j < n; j++) {
            if (ps[i] + qs[j] === k) {
                console.log("Yes");
                return;
            }
        }
    }
    console.log("No");
};
mainTessokuA03();
//# sourceMappingURL=main.js.map