
const mainAwc0029d = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m, k] = stdins[0].trim().split(" ").map(Number);
	const graphs: number[][] = Array.from({length: n}, () => []);
	for(let i = 0; i < m; i++) {
		let [u, v, w] = stdins[1 + i].trim().split(" ").map(Number);
		u--; v--;
		if(w >= k) {
			graphs[u].push(v)
			graphs[v].push(u)
		}
	}

	const queue = new QueueTessokuAwc0029d()
	queue.push(0);
	const dists = Array(n).fill(-1);
	dists[0] = 0

	while(!queue.isEmpty()) {
		const node = queue.pop()
		if(typeof node === "undefined") {
			return;
		}
		const dist = dists[node];

		if(typeof graphs[node] === "undefined") {
			continue;
		}
		for(let i = 0; i < graphs[node].length; i++) {
			const neighborNode = graphs[node][i];

			if(dists[neighborNode] !== -1) {
				continue;
			}

			dists[neighborNode] = dist + 1
			queue.push(neighborNode);
		}
	}

	console.log(dists[n - 1])
}

class QueueTessokuAwc0029d {
	#_input: number[] = [];
	#_output: number[] = [];

	public push(x: number) {
		this.#_input.push(x);
	}

	public pop() {
		let value = this.#_input.pop();
		while (typeof value !== "undefined" ) {
			this.#_output.push(value);
			value = this.#_input.pop();
		}
		if(this.#_output.length > 0) {
			return this.#_output.pop()
		}

		return undefined;
	}

	public isEmpty() {
		return this.#_input.length === 0 && this.#_output.length === 0
	}
}

mainAwc0029d();




