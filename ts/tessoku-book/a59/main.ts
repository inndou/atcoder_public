class SegmentTreeTessokuA59 {
	#_leafSize: number;
	#_trees: number[];

	get leafSize(): number {
		return this.#_leafSize;
	}

	constructor(n: number) {
		this.#_leafSize = 1;
		while (this.#_leafSize < n) {
			this.#_leafSize *= 2;
		}

		const treeSize = this.#_leafSize * 2;
		this.#_trees = Array(treeSize).fill(0);
	}

	public update(leafPos: number, leafValue: number) {
		let childPos = this.#_leafSize + leafPos;
		this.#_trees[childPos] = leafValue;

		while (childPos > 1) {
			let parentPos = Math.floor(childPos / 2);

			const leftChildPos = parentPos * 2;
			const leftRightPos = parentPos * 2 + 1;
			const leftChildValue = this.#_trees[leftChildPos];
			const rightChildValue = this.#_trees[leftRightPos];

			this.#_trees[parentPos] = leftChildValue + rightChildValue;

			childPos = parentPos;
		}
	}

	public query(
		leafLeftPos: number,
		leafRightPos: number,
		segmentRootPos: number,
		segmentLeftPos: number,
		segmentRightPos: number,
	): number {
		// 全部範囲内
		if (leafLeftPos <= segmentLeftPos && segmentRightPos <= leafRightPos) {
			return this.#_trees[segmentRootPos];
		}

		// 全部範囲外
		if (leafLeftPos >= segmentRightPos || leafRightPos <= segmentLeftPos) {
			return 0;
		}

		const segmentMiddlePos = Math.floor((segmentLeftPos + segmentRightPos) / 2);
		const leafLeftValue = this.query(leafLeftPos, leafRightPos, segmentRootPos * 2, segmentLeftPos, segmentMiddlePos);
		const leafRightValue = this.query(leafLeftPos, leafRightPos, segmentRootPos * 2 + 1, segmentMiddlePos, segmentRightPos);
		return leafLeftValue + leafRightValue;
	}

	get trees(): number[] {
		return this.#_trees;
	}
}



const mainTessokuA59 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, q] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");

	const st = new SegmentTreeTessokuA59(n);
	// for(let i = 0; i < 8; i ++) {
	// 	st.
	// }
	for(let i = 0; i < q; i++) {
		const queries = stdins[i + 1].trim().split(" ").map(Number);
		if(queries[0] === 1) {
			const pos = queries[1] - 1;
			const x = queries[2];
			st.update(pos, x)
		} else {
			const l = queries[1] - 1;
			const r = queries[2] - 1;
			// console.log(st.trees)
			console.log(
				st.query(0, r, 1, 0, st.leafSize)
				- st.query(0, l, 1, 0, st.leafSize)
			);
		}
	}
}

mainTessokuA59();
