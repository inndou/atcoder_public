const mainAbc243c = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    const yxs = [];
    for (let i = 0; i < n; i++) {
        const [x, y] = stdins[i + 1].trim().split(" ").map(Number);
        yxs[y] ??= [];
        yxs[y].push({
            pos: x,
            dir: ""
        });
    }
    for (let i = 0; i < Object.keys(yxs).length; i++) {
        yxs[i].sort((x, y) => {
            return x.pos - y.pos;
        });
    }
    console.log(yxs);
};
mainAbc243c();
//# sourceMappingURL=main.js.map