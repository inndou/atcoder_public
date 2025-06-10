const mainAbc214c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    const ss = stdins[1].trim().split(" ").map(BigInt);
    const ts = stdins[2].trim().split(" ").map(BigInt);
    // const dps:BigInt[] = Array(n).fill(Number.MAX_SAFE_INTEGER);
    const dps = Array(n * 2).fill(100100100100100100100100100n);
    for (let i = 0; i < n * 2; i++) {
        if (i > 0) {
            // dps[i] = Math.min(dps[i], dps[i - 1] + ss[i - 1]);
            // Bigint用
            let j;
            if ((i % n) - 1 < 0) {
                j = i - 1;
            }
            else {
                j = (i % n) - 1;
            }
            if (dps[i] > dps[i - 1] + ss[j]) {
                dps[i] = dps[i - 1] + ss[j];
            }
        }
        // dps[i] = Math.min(dps[i], ts[i]);
        if (dps[i] > ts[i % n]) {
            dps[i] = ts[i % n];
        }
        if (i >= n) {
            console.log(dps[i].toString());
        }
    }
};
mainAbc214c();
//# sourceMappingURL=main.js.map