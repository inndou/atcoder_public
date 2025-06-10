const mainAbc242c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const n = Number(stdin);
    let dpPres = Array(9).fill(1);
    const mod = 998244353;
    for (let i = 0; i < n; i++) {
        let dpCurs = Array(9).fill(0);
        for (let j = 0; j < 9; j++) {
            if (j == 0) {
                dpCurs[j] = (dpPres[j] + dpPres[j + 1]) % mod;
            }
            else if (j == 8) {
                dpCurs[j] = (dpPres[j - 1] + dpPres[j]) % mod;
            }
            else {
                dpCurs[j] = (dpPres[j - 1] + dpPres[j] + dpPres[j + 1]) % mod;
            }
        }
        dpPres = dpCurs;
    }
    const ans = dpPres.reduce((x, y) => (x + y) % mod);
    console.log(ans);
    // const dp = Array.from({length: n}, () => Array(9).fill(0))
    // dp[0] = Array(9).fill(1);
    //
    // for(let i = 1; i < n; i++) {
    // 	for(let j = 0; j < 9; j++) {
    // 		if(j > 0) {
    // 			dp[i][j] += dp[i - 1][j - 1] % 998244353
    // 		}
    // 		dp[i][j] += dp[i - 1][j] % 998244353
    // 		if(j < 8) {
    // 			dp[i][j] += dp[i - 1][j + 1] % 998244353
    // 		}
    // 	}
    // }
    //
    // console.log(dp[n - 1].reduce((x, y) => (x + y)  % 998244353))
};
mainAbc242c();
//# sourceMappingURL=main.js.map