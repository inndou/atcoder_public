const mainTessokuB13 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, k] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    console.log(as);
    let j = 0;
    let sum = 0;
    let ans = 0;
    for (let i = 0; i < n; i++) {
        while (j < n && as[j] + sum <= k) {
            ans++;
            sum += as[j];
            j++;
        }
        if (j > i) {
            // if(as[j] + sum === k) {
            // 	ans++;
            // }
        }
        else {
            j++;
        }
        sum -= as[i];
    }
    console.log(ans);
};
mainTessokuB13();
//# sourceMappingURL=main.js.map