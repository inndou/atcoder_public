const main = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, q] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ");
    //	let as = [];
    const LEVEL = 30;
    const dps = Array.from({ length: LEVEL + 1 }, () => []);
    dps[0] = [];
    for (let i = 0; i < n; i++) {
        dps[0][i] = as[i] - 1;
    }
    for (let i = 1; i <= LEVEL; i++) {
        for (let j = 0; j < n; j++) {
            dps[i][j] = dps[i - 1][dps[i - 1][j]];
        }
    }
    for (let i = 0; i < q; i++) {
        const [x, y] = stdins[i + 2].trim().split(" ").map(Number);
        let pos = x - 1;
        for (let j = 0; j <= LEVEL; j++) {
            if ((y & (1 << j)) == 1) {
                pos = dps[j][pos];
            }
        }
        console.log(pos + 1);
    }
};
main();
//# sourceMappingURL=main.js.map