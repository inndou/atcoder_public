const mainTessokuA61 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    const graphs = Array.from({ "length": n }, () => []);
    for (let i = 0; i < m; i++) {
        const [a, b] = stdins[i + 1].trim().split(" ").map(Number);
        graphs[a].push(b);
        graphs[b].push(a);
    }
    for (let i = 0; i < n; i++) {
        const text = graphs[i + 1].join(",");
        console.log(`${i}: {${text}}`);
    }
    let a = 1;
};
mainTessokuA61();
//# sourceMappingURL=main.js.map