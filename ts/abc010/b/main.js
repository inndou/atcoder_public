var mainAbc010b = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var _a = stdin.split("\n"), nTmp = _a[0], a = _a[1];
    var n = parseInt(nTmp);
    var as = a.split(" ").map(function (s) { return parseInt(s); });
    var ans = 0;
    for (var _i = 0, as_1 = as; _i < as_1.length; _i++) {
        var a_1 = as_1[_i];
        var base = Math.floor(a_1 / 6);
        var ok = 0;
        var aTmp = a_1;
        if (base == 1) {
            aTmp = aTmp - base;
        }
        if (aTmp > 2) {
            ok += aTmp - 2;
        }
        else {
            ok += aTmp;
        }
        ans += a_1 - ok;
    }
    console.log(ans);
};
mainAbc010b();
//# sourceMappingURL=main.js.map