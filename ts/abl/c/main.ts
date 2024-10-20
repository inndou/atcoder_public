const mainAlbc = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, m] = stdins[0].trim().split(" ").map((x: string) => parseInt(x));
	const graphs: number[][] = [];
	for(let i = 0; i < m; i++) {
		const [a, b] = stdins[i + 1].trim().split(" ").map((x: string) => parseInt(x));
		graphs.push([a - 1, b - 1])
	}

	// console.log(graphs);

	const unionFind = new UnionFind(n);
	for(const graph_values of  graphs) {
		const [a, b] = graph_values;
		unionFind.unite(a, b);
	}

	// const rootNodeSizes = unionFind.rootNodeSizes;
	// console.log(rootNodeSizes);
	//
	const nodeRootNodes = unionFind.nodeRootNodes;
	// console.log(nodeRootNodes);
	//
	// console.log(unionFind.isUnited(0, 1));
	// console.log(unionFind.isUnited(1, 2));
	// console.log(unionFind.isUnited(2, 0));

	let ans = 0;
	for(const hoge of nodeRootNodes) {
		if (hoge === -1) {
			ans++;
		}
	}
	console.log(ans - 1);
}

class UnionFind {
	#_nodeRootNodes;
	#_rootNodeSizes;


	constructor(n: number) {
		this.#_nodeRootNodes = Array(n).fill(-1);
		this.#_rootNodeSizes = Array(n).fill(1)
	}


	public find(node: number): number {
		if (this.#_nodeRootNodes[node] === -1) {
			return node;
		} else {
			const nodes: number[] = [];
			while (this.#_nodeRootNodes[node] >= 0) {
				nodes.push(node)
				node = this.#_nodeRootNodes[node]
			}
			for (const nodeTmp of nodes) {
				this.#_nodeRootNodes[nodeTmp] = node;
			}
			return node;
		}
	}

	unite(nodeA: number, nodeB: number): boolean {
		let nodeARoot = this.find(nodeA);
		let nodeBRoot = this.find(nodeB);

		if (nodeARoot === nodeBRoot) {
			return false;
		}

		// サイズが小さい方をnodeARoot、大きい方をnodeBRootとする
		if (this.#_rootNodeSizes[nodeARoot] > this.#_rootNodeSizes[nodeBRoot]) {
			[nodeARoot, nodeBRoot] = [nodeBRoot, nodeARoot];
		}

		// nodeARootの親をnodeBRootに設定
		this.#_nodeRootNodes[nodeARoot] = nodeBRoot;

		// nodeBRootのサイズを更新
		this.#_rootNodeSizes[nodeBRoot] += this.#_rootNodeSizes[nodeARoot];

		return true;
	}


	isUnited(nodeA: number, nodeB: number): boolean {
		nodeA = this.find(nodeA);
		nodeB = this.find(nodeB);
		return nodeA == nodeB;
	}

	get rootNodeSizes() {
		return this.#_rootNodeSizes
	}
	get nodeRootNodes() {
		return this.#_nodeRootNodes
	}
}


mainAlbc();
