
class UnionFindTessokuA66 {
	#_nodeRootNodes: number[];
	#_rootNodeSizes: number[];



	constructor(n: number) {
		this.#_nodeRootNodes = Array(n).fill(-1);
		this.#_rootNodeSizes = Array(n).fill(1);
	}



	public find(x: number): number {
		if(this.#_nodeRootNodes[x] === -1) {
			return x;
		}

		let node = x;
		const nodes: number[] = []
		while(this.#_nodeRootNodes[node] !== -1) {
			nodes.push(node)
			node = this.#_nodeRootNodes[node];
		}

		for(let node_tmp of nodes) {
			this.#_nodeRootNodes[node_tmp] = node
		}
		return node;
	}

	public unite(x: number, y: number): boolean {
		let xRootNode = this.find(x);
		let yRootNode = this.find(y);
		if(xRootNode === yRootNode) {
			return false;
		}

		if(this.#_rootNodeSizes[xRootNode] < this.#_rootNodeSizes[yRootNode]) { // xが大きい
			[xRootNode, yRootNode] = [yRootNode, xRootNode]
		}

		this.#_nodeRootNodes[yRootNode] = xRootNode;
		this.#_rootNodeSizes[xRootNode] += this.#_rootNodeSizes[yRootNode]

		return true;
	}

	public isUnited(x: number, y: number): boolean {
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
	for(let i = 0; i < q; i++) {
		const queries = stdins[i + 1].trim().split(" ").map(Number);
		const u = queries[1] - 1;
		const v = queries[2] - 1;

		if(queries[0] === 1) {
			unionFind.unite(u, v);
		} else {
			if(unionFind.isUnited(u, v)) {
				console.log("Yes");
			} else {
				console.log("No");
			}
		}
	}

}

mainTessokuA66();
