
class MaxFlowTessokuA68{
	#_n: number;
	#_graph: number[][][];
	#_visiteds: boolean[] = [];


	constructor(n: number) {
		this.#_n = n;
		this.#_graph = Array.from({length: n}, () => []);
	}

	public addEdge(from: number, to: number, capacity: number) {
		const reverse_index_on_from = this.#_graph[from].length
		const reverse_index_on_to = this.#_graph[to].length
		this.#_graph[from].push([to, capacity, reverse_index_on_to]);
		this.#_graph[to].push([from, capacity, reverse_index_on_from]);

	}

	public flow(from: number, target: number) {
		let flowMaxTotal = 0;
		while(true) {
			this.#_visiteds = Array(this.#_n).fill(false);
			const flow = this.#dfs(from, target, Number.MAX_SAFE_INTEGER);
			if(flow === 0) {
				break
			}

			flowMaxTotal += flow;
		}
		return flowMaxTotal;
	}

	#dfs(from: number, target: number, flow: number): number {
		return 0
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

	const maximumFlow = new MaxFlowTessokuA68(n);
	for(let i = 0; i < m; i++) {
		let [a, b, c] = stdins[i + 1].trim().split(" ").map(Number);
		a--; b--;
		maximumFlow.addEdge(a, b, c)
	}

	console.log(maximumFlow.flow(0,n - 1))
}


mainTessokuA68();

// class MaxFlowTessokuA68 {
// 	#_n: number;
// 	#_graphs: number[][][];
// 	#_visiteds: boolean[] = [];
//
// 	constructor(n: number) {
// 		this.#_n = n;
// 		this.#_graphs = Array.from({length: n}, () => []);
// 	}
//
// 	public addEdge(from: number, to: number, capacity: number) {
// 		const reverseIndexOnTo = this.#_graphs[to].length;
// 		const reverseIndexOnFrom= this.#_graphs[from].length;
// 		this.#_graphs[from].push([to, capacity, reverseIndexOnTo]);
// 		this.#_graphs[to].push([from, 0, reverseIndexOnFrom]);
// 	}
//
// 	public flow(from: number, target: number): number {
// 		let flowMaxTotal = 0;
// 		while(true) {
// 			this.#_visiteds = Array(this.#_n).fill(false);
// 			const flow = this.#dfs(from, target, Number.MAX_SAFE_INTEGER);
// 			if(flow === 0) {
// 				break;
// 			}
// 			flowMaxTotal += flow;
// 		}
// 		return flowMaxTotal;
// 	}
//
// 	#dfs(from: number, target: number, flow: number): number {
// 		// 再帰完了条件
// 		if(from === target) {
// 			return flow;
// 		}
//
// 		this.#_visiteds[from] = true;
//
// 		let flowMax = 0;
// 		for(const reverseIndexOnFrom in this.#_graphs[from]) {
// 			const [to, capacity, reverseIndexOnTo] = this.#_graphs[from][Number(reverseIndexOnFrom)];
//
// 			// 探索済み
// 			if (this.#_visiteds[to]) {
// 				continue;
// 			}
//
// 			// 容量0
// 			if(capacity === 0) {
// 				continue;
// 			}
//
// 			flowMax = this.#dfs(to, target, Math.min(capacity, flow));
// 			if(flowMax > 0) {
// 				this.#_graphs[from][Number(reverseIndexOnFrom)][1] -= flowMax;
// 				this.#_graphs[to][reverseIndexOnTo][1] += flowMax;
// 				break;
// 			}
// 		}
//
// 		return flowMax;
// 	}
//
//
// }
