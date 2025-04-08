const mainTessokuA74 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    for (let i = 0; i < n; i++) {
        const ps = stdins[i + 1].trim().split(" ").map(Number);
        console.log(ps);
    }
};
mainTessokuA74();
//# sourceMappingURL=main.js.map