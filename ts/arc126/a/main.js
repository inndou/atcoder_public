var mainArc126a = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var t = stdins[0];
    for (var i = 1; i <= t; i++) {
        var _a = stdins[i].split(" ").map(function (x) { return parseInt(x); }), n2 = _a[0], n3 = _a[1], n4 = _a[2];
        var ans = 0;
        var isExist = true;
        while (isExist) {
            isExist = false;
            if (Math.floor(n4 / 1) >= 1 && Math.floor(n3 / 2) >= 1) {
                var mag = Math.min(Math.floor(n4 / 1), Math.floor(n3 / 2));
                n4 -= mag;
                n3 -= 2 * mag;
                isExist = true;
                ans += mag;
            }
            else if (Math.floor(n3 / 2) >= 1 && Math.floor(n2 / 2) >= 1) {
                var mag = Math.min(Math.floor(n3 / 2), Math.floor(n2 / 2));
                n3 -= 2 * mag;
                n2 -= 2 * mag;
                isExist = true;
                ans += mag;
            }
            else if (Math.floor(n4 / 2) >= 1 && Math.floor(n2 / 1) >= 1) {
                var mag = Math.min(Math.floor(n4 / 2), Math.floor(n2 / 1));
                n4 -= 2 * mag;
                n2 -= mag;
                isExist = true;
                ans += mag;
            }
            else if (Math.floor(n4 / 1) >= 1 && Math.floor(n2 / 3) >= 1) {
                var mag = Math.min(Math.floor(n4 / 1), Math.floor(n2 / 3));
                n4 -= mag;
                n2 -= 3 * mag;
                isExist = true;
                ans += mag;
            }
            else if (Math.floor(n2 / 5) >= 1) {
                var mag = Math.floor(n2 / 5);
                n2 -= 5 * mag;
                isExist = true;
                ans += mag;
            }
        }
        console.log(ans);
    }
};
mainArc126a();
//# sourceMappingURL=main.js.map