class UnionFindTessokuA67 {
    #_nodeRootNodes;
    #_rootNodeSizes;
    constructor(n) {
        this.#_nodeRootNodes = Array(n).fill(-1);
        this.#_rootNodeSizes = Array(n).fill(1);
    }
    find(x) {
        if (this.#_nodeRootNodes[x] === -1) {
            return x;
        }
        let node = x;
        const nodes = [];
        while (this.#_nodeRootNodes[node] !== -1) {
            nodes.push(node);
            node = this.#_nodeRootNodes[node];
        }
        for (let node_tmp of nodes) {
            this.#_nodeRootNodes[node_tmp] = node;
        }
        return node;
    }
    unite(x, y) {
        let xRootNode = this.find(x);
        let yRootNode = this.find(y);
        if (xRootNode === yRootNode) {
            return false;
        }
        if (this.#_rootNodeSizes[xRootNode] < this.#_rootNodeSizes[yRootNode]) { // xが大きい
            [xRootNode, yRootNode] = [yRootNode, xRootNode];
        }
        this.#_nodeRootNodes[yRootNode] = xRootNode;
        this.#_rootNodeSizes[xRootNode] += this.#_rootNodeSizes[yRootNode];
        return true;
    }
    isUnited(x, y) {
        return this.find(x) === this.find(y);
    }
}
const mainTessokuA67 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    // 	const abcs = stdins.slice(1, n + 1).map((stdin: string) => {
    // 		return stdin.trim().split(" ").map(Number);
    // 	});
    const abcs = [];
    for (let i = 0; i < m; i++) {
        const [a, b, c] = stdins[i + 1].trim().split(" ").map(Number);
        abcs.push([a, b, c]);
    }
    // クラスカル法
    abcs.sort((x, y) => x[2] - y[2]);
    const unionFind = new UnionFindTessokuA67(n);
    let ans = 0;
    for (let i = 0; i < m; i++) {
        const [a, b, c] = abcs[i];
        if (!unionFind.isUnited(a - 1, b - 1)) {
            unionFind.unite(a - 1, b - 1);
            ans += c;
        }
    }
    console.log(ans);
};
mainTessokuA67();
//# sourceMappingURL=main.js.map