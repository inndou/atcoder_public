
class SegmentTreeTessokuA58 {
	#_leafSize: number;
	#_trees: number[];

	constructor(n: number) {
		this.#_leafSize = 1;
		while(this.#_leafSize <= n) {
			this.#_leafSize *= 2;
		}

		const treeSize = this.#_leafSize;
		this.#_trees = Array(treeSize).fill(0);
	}

	public update(leafPos: number, leafValue: number) {
		let childPos = leafPos + this.#_leafSize
		let childValue = this.#_trees[childPos];

		while (childPos > 1) {
			const parentPos = childPos;

			const childLeftPos = Math.floor(parentPos / 2);
			const childRightPos = Math.floor(parentPos / 2) + 1;
			const childLeftValue = this.#_trees[childLeftPos];
			const childRightValue = this.#_trees[childRightPos];
			this.#_trees[parentPos] = Math.max(childRightValue, childLeftValue);

			childValue = parentPos;
		}
	}

	public query(
		leftPos: number, rightPos: number,
		segmentRoot: number, segmentLeftPos: number, segmentRightPos: number
	): number {
		return this.dfs(
			leftPos, rightPos,
			1, 0, this.#_leafSize);
	}

	public dfs(
		leftPos: number, rightPos: number,
		segmentRoot: number, segmentLeftPos: number, segmentRightPos: number
	): number {
		return 1;
	}


}


const mainTessokuA58 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, q] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const segmentTree = new SegmentTreeTessokuA58(n);
	for(let i = 0; i < q; i++) {
		const queries = stdins[i + 1].trim().split(" ").map(Number);

		if(queries[0] === 1) {
			const pos = queries[1] - 1;
			const x = queries[2];

			segmentTree.update(pos, x);

		} else {
			const l = queries[1] - 1;
			const r = queries[2] - 1;

			console.log(segmentTree.update(l, r));
		}
	}
}

mainTessokuA58();

// class SegmentTreeTessokuA58 {
// 	#_leafSize: number;
// 	#_trees: number[];
//
// 	public getLeafSize() {
// 		return this.#_leafSize;
// 	}
//
// 	public constructor(n: number) {
// 		this.#_leafSize = 1;
//
// 		while (this.#_leafSize < n) {
// 			this.#_leafSize *= 2;
// 		}
//
// 		// i-indexed
// 		const treeSize = this.#_leafSize * 2;
// 		this.#_trees = Array(treeSize + 1).fill(0);
// 	}
//
// 	public update(leafPos: number, leafValue: number) {
// 		// 初期値
// 		let childPos: number = leafPos + this.#_leafSize - 1;
// 		this.#_trees[childPos] = leafValue;
//
// 		let parentPos = childPos;
// 		while (parentPos > 1) {
// 			// 完全二分木類似(1-indexed)
// 			parentPos = Math.floor(childPos / 2);
//
// 			// 子の値を反映して上昇
// 			let childLeftValue = this.#_trees[parentPos * 2];
// 			let childRightValue = this.#_trees[parentPos * 2 + 1];
// 			this.#_trees[parentPos] = Math.max(childLeftValue, childRightValue);
//
// 			childPos = parentPos
// 		}
// 	}
//
// 	public query(leafLeftPos: number, leafRightPos: number, segmentLeftPos: number, segmentRightPos: number, segmentRootPos: number): number {
// 		if(leafRightPos <= segmentLeftPos || segmentRightPos <= leafLeftPos) {
// 			return Number.MIN_SAFE_INTEGER;
// 		}
//
// 		// 全部含む
// 		if(leafLeftPos <= segmentLeftPos && segmentRightPos <= leafRightPos) {
// 			return this.#_trees[segmentRootPos];
// 		}
//
// 		const segmentMiddlePos = Math.floor((segmentLeftPos + segmentRightPos) / 2);
// 		const leftValue = this.query(leafLeftPos, leafRightPos, segmentLeftPos, segmentMiddlePos, segmentRootPos * 2);
// 		const rightValue = this.query(leafLeftPos, leafRightPos, segmentMiddlePos, segmentRightPos, segmentRootPos * 2 + 1);
// 		return Math.max(leftValue, rightValue);
// 	}
// }
