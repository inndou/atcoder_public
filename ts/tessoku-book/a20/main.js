var mainTessokuA20 = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var stdins = stdin.split("\n");
    var s = stdins[0];
    var t = stdins[1];
    var maps = Array.from({ length: s.length + 1 }, function () { return Array(t.length + 1).fill(0); });
    console.log(maps);
    for (var i = 1; i <= s.length; i++) {
        for (var j = 1; j <= t.length; j++) {
            // 文字列が一致
            if (s[i - 1] === t[j - 1]) {
                maps[i][j] = Math.max(maps[i][j - 1], maps[i - 1][j], maps[i - 1][j - 1] + 1);
            }
            else {
                maps[i][j] = Math.max(maps[i][j - 1], maps[i - 1][j]);
            }
        }
    }
    console.log(maps[s.length + 1][t.length - 1]);
};
mainTessokuA20();
//# sourceMappingURL=main.js.map