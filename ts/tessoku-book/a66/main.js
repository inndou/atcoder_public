class UnionFindTessokuA66 {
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
        const xRootNode = this.find(x);
        const yRootNode = this.find(y);
        if (xRootNode === yRootNode) {
            return false;
        }
        if (this.#_rootNodeSizes[xRootNode] < this.#_rootNodeSizes[yRootNode]) { // xが大きい
            [x, y] = [y, x];
        }
        this.#_nodeRootNodes[y] = this.#_nodeRootNodes[x];
        this.#_rootNodeSizes[x] += this.#_rootNodeSizes[y];
        return true;
    }
    isUnited(x, y) {
        return this.find(x) === this.find(y);
    }
}
const mainTessokuA66 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, q] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	let as = [];
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    const unionFind = new UnionFindTessokuA66(n);
    for (let i = 0; i < q; i++) {
        const queries = stdins[i + 1].trim().split(" ").map(Number);
        const u = queries[1] - 1;
        const v = queries[2] - 1;
        if (queries[0] === 1) {
            unionFind.unite(u, v);
        }
        else {
            if (unionFind.isUnited(u, v)) {
                console.log("Yes");
            }
            else {
                console.log("No");
            }
        }
    }
};
mainTessokuA66();
//# sourceMappingURL=main.js.map