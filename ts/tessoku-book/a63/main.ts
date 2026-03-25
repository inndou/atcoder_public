class QueueTessokuA63 {
	#_inputs: number[] = [];
	#_outputs: number[] = [];



	public push(x: number): void {
		this.#_inputs.push(x);
	}

	public pop(): number | undefined {
		if(this.#_outputs.length === 0) {
			while (this.#_inputs.length > 0) {
				this.#_outputs.push(this.#_inputs.pop()!)
			}
		}

		return this.#_outputs.pop();
	}

	public isEmpty(): boolean {
		if(this.#_inputs.length === 0 && this.#_outputs.length === 0) {
			return true;
		}
		return false;
	}

}


const mainTessokuA63 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
	const graphs: number[][] = Array.from({length: n}, () => []);
	for(let i = 0; i < m; i++) {
		const [a, b] = stdins[i + 1].trim().split(" ").map(Number);
		graphs[a - 1].push(b - 1);
		graphs[b - 1].push(a - 1);
	}

	const queue = new QueueTessokuA63()
	queue.push(0);
	const dists: number[] = Array(n).fill(-1);
	dists[0] = 0
	const prevs = Array(n).fill(-1);

	while(!queue.isEmpty()) {
		const node = queue.pop();
		if (typeof node === "undefined") return;
		const dist = dists[node];

		for(const neighborNode of graphs[node]) {
			const neighborDist = dists[neighborNode]

			// 探索済み
			if(neighborDist !== -1) {
				continue;
			}

			dists[neighborNode] = dist + 1;
			queue.push(neighborNode)
			prevs[neighborNode] = node;
		}
	}
	// console.log(dists)
	// console.log(prevs)

	dists.forEach((dist, node) => {
		console.log(dist)
	})











	// const queue = new QueueTessokuA63();
	// queue.push(0);
	//
	// const dists = Array(n).fill(-1);
	// dists[0] = 0;
	//
	// while (!queue.isEmpty()) {
	// 	const node = queue.pop();
	// 	if(typeof node === "undefined") {
	// 		throw Error('Node is undefined.')
	// 	}
	// 	const dist = dists[node];
	//
	// 	for(const neighborNode of graphs[node]) {
	// 		// 探索済み
	// 		if(dists[neighborNode] !== -1) {
	// 			continue;
	// 		}
	//
	// 		dists[neighborNode] = dist + 1;
	// 		queue.push(neighborNode);
	// 	}
	// }
	//
	// console.log(dists.join("\n"))
}

mainTessokuA63();

