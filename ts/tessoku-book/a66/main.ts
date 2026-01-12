import {beforeEach} from "node:test";

class UnionFindTessokuA66 {
	#_nodeRootNodes: number[];
	#_rootNodeSizes: number[];
	#_nodePotentials: number[];



	constructor(n: number) {
		this.#_nodeRootNodes = Array(n).fill(-1);
		this.#_rootNodeSizes = Array(n).fill(0);
		this.#_nodePotentials = Array(n).fill(0);
	}


	public find(nodeX: number): number {
		if(this.#_nodeRootNodes[nodeX] === -1) {
			return nodeX;
		}

		let node = nodeX;
		const nodes = [];
		while (this.#_nodeRootNodes[node] !== -1) {
			nodes.push(node);
			node = this.#_nodeRootNodes[node];
		}

		// TODO 配列の逆順
		for(let i  = nodes.length - 1; i >= 0; i--) {
			this.#_nodeRootNodes[nodes[i]] = node;
		}

		return node;
	}

	public unite(nodeX: number, nodeY: number): boolean {
		let rootNodeX = this.find(nodeX);
		let rootNodeY = this.find(nodeY);

		if(rootNodeX === rootNodeY) {
			return false;
		}

		if(this.#_rootNodeSizes[rootNodeX] < this.#_rootNodeSizes[rootNodeY]) {
			{[rootNodeX, rootNodeY] = [rootNodeY, rootNodeX]};
		}

		// rootNodeX 大きい
		this.#_nodeRootNodes[rootNodeY] = rootNodeX;
		this.#_rootNodeSizes[rootNodeX] += this.#_rootNodeSizes[rootNodeY];

		return true;
	}

	public isUnited(nodeX: number, nodeY: number): boolean {

		const result = this.find(nodeX) === this.find(nodeY)

		return result;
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

	const uf =  new UnionFindTessokuA66(n);
	for(let i = 0; i < q; i++) {
		let [query, u, v] = stdins[i + 1].trim().split(" ").map(Number);
		u--; v--;
		if(query === 1) {
			uf.unite(u, v);
		} else {
			const isUnited = uf.isUnited(u, v);
			if (isUnited) {
				console.log('Yes');
			} else {
				console.log('No');
			}

		}
	}




	// const unionFind = new UnionFindTessokuA66(n);
	// for(let i = 0; i < q; i++) {
	// 	const queries = stdins[i + 1].trim().split(" ").map(Number);
	// 	const u = queries[1] - 1;
	// 	const v = queries[2] - 1;
	//
	// 	if(queries[0] === 1) {
	// 		unionFind.unite(u, v);
	// 	} else {
	// 		if(unionFind.isUnited(u, v)) {
	// 			console.log("Yes");
	// 		} else {
	// 			console.log("No");
	// 		}
	// 	}
	// }

}

mainTessokuA66();






// class UnionFindTessokuA66 {
// 	#_nodeRootNodes: number[];
// 	#_rootNodeSizes: number[];
//
//
//
// 	constructor(n: number) {
// 		this.#_nodeRootNodes = Array(n).fill(-1);
// 		this.#_rootNodeSizes = Array(n).fill(1);
// 	}
//
//
//
// 	public find(x: number): number {
// 		if(this.#_nodeRootNodes[x] === -1) {
// 			return x;
// 		}
//
// 		let node = x;
// 		const nodes: number[] = []
// 		while(this.#_nodeRootNodes[node] !== -1) {
// 			nodes.push(node)
// 			node = this.#_nodeRootNodes[node];
// 		}
//
// 		for(let node_tmp of nodes) {
// 			this.#_nodeRootNodes[node_tmp] = node
// 		}
// 		return node;
// 	}
//
// 	public unite(x: number, y: number): boolean {
// 		let xRootNode = this.find(x);
// 		let yRootNode = this.find(y);
// 		if(xRootNode === yRootNode) {
// 			return false;
// 		}
//
// 		if(this.#_rootNodeSizes[xRootNode] < this.#_rootNodeSizes[yRootNode]) { // xが大きい
// 			[xRootNode, yRootNode] = [yRootNode, xRootNode]
// 		}
//
// 		this.#_nodeRootNodes[yRootNode] = xRootNode;
// 		this.#_rootNodeSizes[xRootNode] += this.#_rootNodeSizes[yRootNode]
//
// 		return true;
// 	}
//
// 	public isUnited(x: number, y: number): boolean {
// 		return this.find(x) === this.find(y);
// 	}
// }
