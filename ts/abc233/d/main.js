const mainAbc233d = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    // const n = Number(stdins[0].trim());
    const [n, k] = stdins[0].trim().split(" ").map(BigInt);
    const as = stdins[1].trim().split(" ").map(BigInt);
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    let j = 0;
    let sum = 0n;
    let ans = 0n;
    for (let i = 0; i < n; i++) {
        if (i !== 0) {
            sum -= as[i];
        }
        while (j < n && sum <= k) {
            sum += as[j];
            if (sum === k) {
                ans++;
            }
            j++;
        }
        if (j < i) {
            sum += as[i];
            if (sum === k) {
                ans++;
            }
        }
        else {
            j--;
        }
    }
    console.log(ans);
};
mainAbc233d();
//# sourceMappingURL=main.js.map