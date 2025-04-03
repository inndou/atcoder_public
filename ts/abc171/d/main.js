var mainAbc171b = function () {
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
    var ans = 0;
    for (var _b = 0, _c = Object.entries(dists); _b < _c.length; _b++) {
        var _d = _c[_b], key = _d[0], value = _d[1];
        ans += parseInt(key) * value;
    }
    for (var i = 0; i < q; i++) {
        var _e = stdins[3 + i].split(" ").map(function (x) { return parseInt(x); }), b = _e[0], c = _e[1];
        var moveAmount = 0;
        if (typeof dists[b] !== "undefined") {
            moveAmount = dists[b];
            ans -= b * moveAmount;
            dists[b] = 0;
        }
        if (typeof dists[c] === "undefined") {
            dists[c] = moveAmount;
        }
        else {
            dists[c] += moveAmount;
        }
        ans += c * moveAmount;
        console.log(ans);
    }
};
mainAbc171b();
//# sourceMappingURL=main.js.map