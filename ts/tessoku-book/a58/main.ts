
class SegmentTreeTessokuA58 {
	#_trees: number[];
	#_leafSize: number;

	constructor(n: number) {
		this.#_leafSize = 1;
		while(this.#_leafSize < n) {
			this.#_leafSize *= 2;
		}
		this.#_trees = Array(this.#_leafSize * 2).fill(0)
	}

	public update(leafPos: number, leafValue: number) {
		let childPos = leafPos + this.#_leafSize;
		this.#_trees[childPos] = leafValue;

		while (childPos > 1) {
			let parentPos = Math.floor(childPos / 2);

			const childLeftPos = parentPos * 2;
			const childRightPos = parentPos * 2 + 1;
			this.#_trees[parentPos] = Math.max(
				this.#_trees[childLeftPos],
				this.#_trees[childRightPos]
			)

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
		// 全部含む
		if(leafLeftPos <= segmentLeftPos && segmentRightPos <= leafRightPos) {
			return this.#_trees[segmentRootPos];
		}

		// 全部含まない
		if(leafRightPos <= segmentLeftPos || segmentRightPos <= leafLeftPos ) {
			return 0;
		}

		const segmentMidPos = Math.floor((segmentLeftPos + segmentRightPos) / 2);
		const leafLeftValue = this.query(leafLeftPos, leafRightPos, segmentRootPos * 2, segmentLeftPos, segmentMidPos);
		const leafRightValue = this.query(leafLeftPos, leafRightPos, segmentRootPos * 2 + 1, segmentMidPos, segmentRightPos);
		return Math.max(leafLeftValue, leafRightValue);
	}

	getTrees(): number[] {
		return this.#_trees
	}

	getLeafSize(): number {
		return this.#_leafSize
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

	const st = new SegmentTreeTessokuA58(n + 1);
	// st.update(0, 5);
	// st.update(1, 4);
	// st.update(2, 10);
	// st.update(3, 10);
	// st.update(4, 1);
	// console.log(st.query(0, 3, 1, 0, st.getLeafSize()))
	for(let i = 0; i < q; i++) {
		const queries = stdins[i + 1].trim().split(" ").map(Number);
		if(queries[0] === 1) {
			const pos = queries[1] - 1;
			const x = queries[2];
			// console.log(queries)
			// console.log(pos, x)
			st.update(pos, x)
		} else {
			const l = queries[1]- 1
			const r = queries[2]- 1
			// console.log(queries)
			// console.log(l, r)
			console.log(st.query(l, r, 1, 0, st.getLeafSize()));
			// console.log(st.getTrees())
		}
	}

	// const segmentTree = new SegmentTreeTessokuA58(n);
	// for (let i = 0; i < q; i++) {
	//     const queries = stdins[i + 1].trim().split(" ").map(Number);
	//     if (queries[0] === 1) {
	//         const pos = queries[1] - 1;
	//         const x = queries[2];
	//         segmentTree.update(pos, x);
	//     }
	//     else {
	//         const l = queries[1];
	//         const r = queries[2];
	//         console.log(segmentTree.query(l, r));
	//     }
	// }
};
mainTessokuA58();

// class SegmentTreeTessokuA58 {
//     #_leafSize;
//     #_trees;
//     constructor(n) {
//         this.#_leafSize = 1;
//         while (this.#_leafSize < n) {
//             this.#_leafSize *= 2;
//         }
//         const treeSize = this.#_leafSize * 2;
//         this.#_trees = [...Array(treeSize + 1)].fill(0);
//     }
//     update(leafPos, leafValue) {
//         let childPos = this.#_leafSize + leafPos;
//         this.#_trees[childPos] = leafValue;
//         while (childPos > 1) {
//             const parentPos = Math.floor(childPos / 2);
//             const childLeftPos = parentPos * 2;
//             const childRightPos = parentPos * 2 + 1;
//             const parentValue = Math.max(this.#_trees[childLeftPos], this.#_trees[childRightPos]);
//             this.#_trees[parentPos] = parentValue;
//             childPos = parentPos;
//         }
//     }
//     #dfs(leafLeftPos, leafRightPos, segmentLeftPos, segmentRightPos, segmentRootPos) {
//         // 全部含まない
//         if (segmentRightPos <= leafLeftPos || leafRightPos <= segmentLeftPos) {
//             return Number.MIN_SAFE_INTEGER;
//         }
//         // 全部含む
//         if (leafLeftPos <= segmentLeftPos && segmentRightPos <= leafRightPos) {
//             return this.#_trees[segmentRootPos];
//         }
//         // TODO Math.floor いる？
//         const segmentMiddlePos = Math.floor((segmentLeftPos + segmentRightPos) / 2);
//         const leftValue = this.#dfs(leafLeftPos, leafRightPos, segmentLeftPos, segmentMiddlePos, segmentRootPos * 2);
//         const rightValue = this.#dfs(leafLeftPos, leafRightPos, segmentMiddlePos, segmentRightPos, segmentRootPos * 2 + 1);
//         return Math.max(leftValue, rightValue);
//     }
//     query(leafLeftPos, leafRightPos) {
//         return this.#dfs(leafLeftPos, leafRightPos, 0, this.#_leafSize, 1);
//     }
// }
