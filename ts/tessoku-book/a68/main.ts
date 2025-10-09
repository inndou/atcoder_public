
class MaximumFlowTessokuA68{
	#_size: number;
	#_visiteds: boolean[] = [];
	#_graphs: number[][][];

	constructor(n: number) {
		this.#_size = n;
		this.#_graphs = [];
		for(let i = 0; i < this.#_size; i++) {
			this.#_graphs[i] = [];
		}
	}

	public addEdge(from: number, to: number, capacity: number) {
		const reverseIndexOnTo = this.#_graphs[to].length;
		const reverseIndexOnFrom = this.#_graphs[from].length;
		this.#_graphs[from].push([to, capacity, reverseIndexOnTo]);
		this.#_graphs[to].push([from, 0, reverseIndexOnFrom]);
	}

	public flow(from: number, to: number): number {
		let flowMaxTotal = 0;
		while (true) {
			this.#_visiteds = Array(this.#_size).fill(false);

			const flowMax = this.#dfs(from, to, Number.MAX_SAFE_INTEGER);
			if(flowMax === 0) {
				break;
			}
			flowMaxTotal += flowMax;
		}
		return flowMaxTotal;
	}

	#dfs(from: number, target: number, flow: number): number {
		// 再帰完了条件
		if(from === target) {
			return flow;
		}
		this.#_visiteds[from] = true;

		for(let reverseIndexOnFrom = 0; reverseIndexOnFrom < this.#_graphs[from].length; reverseIndexOnFrom++) {
			const [to, capacity, reverseIndexOnTo] = this.#_graphs[from][reverseIndexOnFrom];

			// 探索済み
			if(this.#_visiteds[to]) {
				continue;
			}

			// 容量0
		if(capacity === 0) {
				continue;
			}

			const flowMax = this.#dfs(to, target, Math.min(flow, capacity));
			if(flowMax > 0) {
				this.#_graphs[from][reverseIndexOnFrom][1] -= flowMax;
				this.#_graphs[to][reverseIndexOnTo][1] += flowMax;
				return flowMax;
			}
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
	for(let i = 0; i < m; i++) {
		let [a, b, c] = stdins[i + 1].trim().split(" ").map(Number);
		a--; b--;
		maximumFlow.addEdge(a, b, c)
	}

	console.log(maximumFlow.flow(0,n - 1))
}

mainTessokuA68();
