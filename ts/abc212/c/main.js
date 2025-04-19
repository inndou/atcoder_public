const mainAbc212C = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, m] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);
    const bs = stdins[2].trim().split(" ").map(Number);
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    as.sort((x, y) => x - y);
    bs.sort((x, y) => x - y);
    let j = 0;
    let min = Number.MAX_SAFE_INTEGER;
    for (let i = 0; i < n; i++) {
        // min
        while (typeof bs[j] !== 'undefined' && bs[j] <= as[i]) {
            min = Math.min(min, Math.abs(as[i] - bs[j]));
            j++;
        }
        min = Math.min(min, Math.abs(as[i] - bs[j]));
    }
    console.log(min);
};
mainAbc212C();
//# sourceMappingURL=main.js.map