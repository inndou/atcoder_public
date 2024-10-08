var main = function () {
    var _a;
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var n = parseInt(stdins[0]);
    var as = stdins[1].split(" ").map(function (x) { return parseInt(x); });
    var q = parseInt(stdins[2]);
    var dists = {};
    for (var _i = 0, as_1 = as; _i < as_1.length; _i++) {
        var a = as_1[_i];
        (_a = dists[a]) !== null && _a !== void 0 ? _a : (dists[a] = 0);
        dists[a]++;
    }
    console.log(dists);
    for (var i = 0; i < q; i++) {
        var _b = stdins[3 + i].split(" ").map(function (x) { return parseInt(x); }), b = _b[0], c = _b[1];
        var moveAmount = 0;
        if (typeof dists[b] === "undefined") {
            moveAmount = dists[b];
            dists[b] = 0;
        }
        if (typeof dists[c] === "undefined") {
            dists[c] = moveAmount;
        }
        else {
            dists[c] += moveAmount;
        }
    }
    console.log(dists);
};
main();
//# sourceMappingURL=main.js.map