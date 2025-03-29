const mainTessokuA65 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);
    //	let as = [];
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    const dps = Array(n).fill(0);
    for (let i = n - 2; i >= 0; i--) {
        const a = as[i];
        dps[a - 1] += dps[i + 1] + 1;
    }
    console.log(dps);
};
mainTessokuA65();
//# sourceMappingURL=main.js.map