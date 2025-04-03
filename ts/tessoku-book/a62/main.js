const mainTessokuA61 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	let as = [];
    // 	const abs = stdins.slice(1, n).map((x: string) => {
    // 		return x.trim().split(" ").map(Number);
    // 	})
    const graphs = Array.from({ length: n }, () => []);
    stdins.slice(1, n + 1).forEach((x) => {
        const [a, b] = x.trim().split(" ").map(Number);
        graphs[a - 1].push(b - 1);
        graphs[b - 1].push(a - 1);
    });
    const visiteds = Array(n).fill(false);
    dfs(0, graphs, visiteds);
    if (visiteds.every(x => x)) {
        console.log("The graph is connected.");
    }
    else {
        console.log("The graph is not connected.");
    }
};
function dfs(node, graphs, visiteds) {
    // 再帰完了条件
    // graphsにkeyなし
    for (const neighborNode of graphs[node]) {
        if (visiteds[neighborNode]) {
            continue;
        }
        visiteds[neighborNode] = true;
        dfs(neighborNode, graphs, visiteds);
    }
}
mainTessokuA61();
//# sourceMappingURL=main.js.map