class MaximumFlowTessokuA68 {
    #_size;
    #_visiteds = [];
    #_graphs;
    constructor(n) {
        this.#_size = n;
        this.#_graphs = [];
        for (let i = 0; i < this.#_size; i++) {
            this.#_graphs[i] = [];
        }
    }
    addEdge(from, to, capacity) {
        const reverseIndexOnTo = this.#_graphs[to].length;
        const reverseIndexOnFrom = this.#_graphs[from].length;
        this.#_graphs[from].push([to, capacity, reverseIndexOnTo]);
        this.#_graphs[to].push([from, 0, reverseIndexOnFrom]);
    }
    flow(from, to) {
        let flowMaxTotal = 0;
        while (true) {
            this.#_visiteds = Array(this.#_size).fill(false);
            const flowMax = this.#dfs(from, to, Number.MAX_SAFE_INTEGER);
            if (flowMax === 0) {
                break;
            }
            flowMaxTotal += flowMax;
        }
        return flowMaxTotal;
    }
    #dfs(from, target, flow) {
        // 再帰完了条件
        if (from === target) {
            return flow;
        }
        this.#_visiteds[from] = true;
        for (let reverseIndexOnFrom = 0; this.#_graphs[from].length; reverseIndexOnFrom++) {
            const [to, capacity, reverseIndexOnTo] = this.#_graphs[from][reverseIndexOnFrom];
            // 探索済み
            if (this.#_visiteds[to]) {
                continue;
            }
            // 容量0
            if (capacity === 0) {
                continue;
            }
            const flowMax = this.#dfs(to, target, Math.min(flow, capacity));
            this.#_graphs[from][reverseIndexOnFrom][1] -= flowMax;
            this.#_graphs[to][reverseIndexOnTo][1] += flowMax;
            return flowMax;
        }
        return 0;
    }
}
const mainTessokuA68 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    const maximumFlow = new MaximumFlowTessokuA68(n);
    for (let i = 0; i < m; i++) {
        let [a, b, c] = stdins[i + 1].trim().split(" ").map(Number);
        a--;
        b--;
        maximumFlow.addEdge(a, b, c);
    }
    console.log(maximumFlow.flow(0, n - 1));
};
// class MaximumFlowTessokuA68 {
// 	#_size: number;
// 	#_visited: boolean[] = [];
// 	#_graphs: number[][][] = [];
//
//
//
// 	constructor(n: number) {
// 		this.#_size = n;
// 		for(let i = 0; i < n; i++) {
// 			this.#_graphs[i] = [];
// 		}
// 	}
//
// 	public addEdge(from: number, to: number, flowMax: number) {
// 		// TODO
// 		this.#_graphs[from].push([to, flowMax, this.#_graphs[to].length]);
// 		// TODO TODO
// 		this.#_graphs[to].push([from, 0, this.#_graphs[from].length - 1]);
// 	}
//
// 	public flowMax(from: number, to: number) {
// 		let totalFlow = 0;
// 		while (true) {
// 			this.#_visited = Array(this.#_size).fill(false);
//
// 			const flow = this.#dfs(from, to, Number.MAX_SAFE_INTEGER);
//
// 			totalFlow += flow;
//
// 			if (flow === 0) {
// 				break;
// 			}
// 		}
//
// 		return totalFlow;
// 	}
//
// 	#dfs(pos: number, targetPos: number, flow: number): number {
// 		// 再帰完了条件
// 		if(pos === targetPos) {
// 			return flow;
// 		}
//
// 		this.#_visited[pos] = true;
//
// 		for(const key in this.#_graphs[pos]) {
// 			const edges = this.#_graphs[pos][key];
//
// 			// 探索済み
// 			// TODO
// 			if(this.#_visited[edges[0]]) {
// 				continue;
// 			}
// 			// 容量0
// 			if(edges[1] === 0) {
// 				continue;
// 			}
//
// 			const flowMax = this.#dfs(edges[0], targetPos, Math.min(flow, edges[1]));
//
// 			if(flowMax >= 1) {
// 				this.#_graphs[pos][key][1] -= flowMax;
// 				this.#_graphs[edges[0]][edges[2]][1] += flowMax;
// 				return flowMax;
// 			}
// 		}
//
// 		return 0;
// 	}
// }
//
mainTessokuA68();
//# sourceMappingURL=main.js.map