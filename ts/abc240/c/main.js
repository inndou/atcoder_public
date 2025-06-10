const mainAbc240c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, x] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    const max = 100;
    // const dps: boolean[] = Array(max + 1).fill(false)
    const dps = Array.from({ length: 100 }, () => Array(max + 1).fill(false));
    dps[0][0] = true;
    for (let i = 1; i <= n; i++) {
        const [a, b] = stdins[i].trim().split(" ").map(Number);
        for (let j = 0; j <= max; j++) {
            if (typeof dps[i - 1][j - a] !== "undefined" && dps[i - 1][j - a]) {
                dps[i][j] = true;
            }
            if (typeof dps[i - 1][j - b] !== "undefined" && dps[i - 1][j - b]) {
                dps[i][j] = true;
            }
        }
    }
    console.log(dps);
    if (dps[n][x]) {
        console.log('Yes');
    }
    else {
        console.log('No');
    }
};
mainAbc240c();
//# sourceMappingURL=main.js.map