var mainArc156a = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var t = Number(stdins[0]);
    for (var i = 0; i < t; i++) {
        var n = Number(stdins[2 * i + 1]);
        var ss = stdins[2 * i + 2].split("");
        // console.log(n)
        // console.log(ss);
        var count = 0;
        // 偶数ラインが偶数
        // 奇数ラインが奇数
        for (var _i = 0, ss_1 = ss; _i < ss_1.length; _i++) {
            var s = ss_1[_i];
            if (s === "1") {
                count++;
            }
        }
        if (count % 2 === 0) {
            console.log(Math.floor(count / 2));
        }
        else {
            console.log("-1");
        }
    }
};
mainArc156a();
//# sourceMappingURL=main.js.map