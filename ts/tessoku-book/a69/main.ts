
class MaximumFlowTessokuA69{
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


const mainTessokuA69 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const cs = []
	for(let i = 0; i < n; i++) {
		cs[i] =  stdins[i + 1].trim();
	}
	// console.log(cs);

	const graphs: number[][] = Array.from({length: n * 2 + 2}, () => []);
	for(let i = 0; i < n; i++) {
		graphs[n * 2].push(i);
		graphs[n + i].push(n * 2 + 1);
	}
	for(let i = 0; i < n; i++) {
		for (let j = 0; j < n; j++) {
			if(cs[i][j] === "#" ) {
				graphs[i].push(n + j);
			}
		}
	}

	const maximumFlow = new MaximumFlowTessokuA69(2 * n + 2);
	graphs.forEach((tos, from) => {
		tos.forEach(to => {
			// console.log(from, to)
			maximumFlow.addEdge(from, to, 1);
		});
	})

	const flowMaxTotal = maximumFlow.flow(n * 2, n * 2 + 1);
	console.log(flowMaxTotal);

	// console.log(graphs);

}

mainTessokuA69();
