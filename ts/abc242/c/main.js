var mainAbc242c = function () {
    var stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    var n = Number(stdin);
    var dp = Array.from({ length: n }, function () { return Array(9).fill(0); });
    dp[0] = Array(9).fill(1);
    for (var i = 1; i < n; i++) {
        for (var j = 0; j < 9; j++) {
            if (j > 0) {
                if (dp[i][j - 1] == null) {
                    dp[i][j - 1] += dp[i - 1][j] + 1;
                }
                else {
                    dp[i][j - 1] += Math.max(dp[i][j - 1] + 1, dp[i - 1][j] + 1);
                }
            }
            if (j < 9) {
                if (dp[i][j + 1] == null) {
                    dp[i][j + 1] += dp[i - 1][j] + 1;
                }
                else {
                    dp[i][j + 1] += Math.max(dp[i][j + 1] + 1, dp[i - 1][j] + 1);
                }
            }
        }
    }
    console.log(dp);
};
mainAbc242c();
//# sourceMappingURL=main.js.map