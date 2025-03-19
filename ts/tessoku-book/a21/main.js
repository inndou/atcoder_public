const mainTessokuA21 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0]);
    //	const [n, m] = stdins[0].split(" ").map(Number);
    //	const as = stdins[0].split(" ");
    let pas = Array.from({ length: n }, () => []);
    for (let i = 0; i < n; i++) {
        const [p, a] = stdins[i + 1].split(" ").map(Number);
        pas[i] = [p - 1, a];
    }
    const dps = Array.from({ length: n }, () => Array(n).fill(0));
    for (let length = n - 2; length >= 0; length--) {
        for (let l = 0; l <= n - length; l++) {
            const r = l + length;
            let score1 = 0; // l
            if (typeof pas[l - 1] !== "undefined" && l <= pas[l - 1][0] && pas[l - 1][0] <= r) {
                score1 = pas[l - 1][1];
            }
            let score2 = 0; // r
            if (typeof pas[r + 1] !== "undefined" && l <= pas[r + 1][0] && pas[r + 1][0] <= r) {
                score2 = pas[r + 1][1];
            }
            if (l === 0) {
                dps[l][r] = dps[l][r + 1] + score2;
            }
            else if (r === n - 1) {
                dps[l][r] = dps[l - 1][r] + score1;
            }
            else {
                dps[l][r] = Math.max(dps[l - 1][r] + score1, dps[l][r + 1] + score2);
            }
        }
    }
    const hoge = '';
    console.log(dps);
};
mainTessokuA21();
//# sourceMappingURL=main.js.map