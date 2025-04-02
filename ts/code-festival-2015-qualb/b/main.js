var main = function () {
    var _a;
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var _b = stdins[0], n = _b[0], m = _b[1];
    var as = stdins[1].split(" ").slice(0);
    var dists = {};
    for (var _i = 0, as_1 = as; _i < as_1.length; _i++) {
        var a = as_1[_i];
        (_a = dists[a]) !== null && _a !== void 0 ? _a : (dists[a] = 0);
        dists[a]++;
    }
    // maxが複数ある場合は考慮しなくてもok
    var sum = 0;
    var maxValue = Number.MIN_SAFE_INTEGER;
    var maxKey = "";
    for (var _c = 0, _d = Object.entries(dists); _c < _d.length; _c++) {
        var _e = _d[_c], key = _e[0], value = _e[1];
        if (value > maxValue) {
            maxValue = value;
            maxKey = key;
        }
        sum += value;
    }
    if (maxValue > (sum / 2)) {
        console.log(maxKey);
    }
    else {
        console.log("?");
    }
};
main();
//# sourceMappingURL=main.js.map