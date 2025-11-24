
const bisectLeftTessokuB58 = (n: number, xs: number[]) :number => {
	let ok = -1;
	let ng = xs.length;
	while (ng - ok > 1) {
		const mid = Math.floor((ok + ng) / 2);
		if(xs[mid] < n) {
			ok = mid;
		} else {
			ng = mid;
		}
	}
	return ok + 1
}

const bisectRightTessokuB58 = (n: number, xs: number[]) :number => {
	let ok = -1;
	let ng = xs.length;
	while (ng - ok > 1) {
		const mid = Math.floor((ok + ng) / 2);
		if(xs[mid] <= n) {
			ok = mid;
		} else {
			ng = mid;
		}
	}
	return ok + 1
}
const mainTessokuB58 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, l, r] = stdins[0].trim().split(" ").map(Number);
	const xs = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});


	const st = new SegmentTreeTessokuB58(n)
	for(let i = 1; i < n; i++) {
		const lPos = bisectLeftTessokuB58(xs[i] - r, xs);
		// console.log(xs[i] - r, lPos);
		const rPos = bisectRightTessokuB58(xs[i] - l, xs);
		// console.log(xs[i] - l, rPos);
		const value = st.query(lPos, rPos, 1, 0, st.leafSize);
		st.update(i, value + 1)
	}

	const ans = st.query(n - 1, n, 1, 0, st.leafSize);
	console.log(ans);
	// const ans = st.query(0, st.leafSize, 1, 0, st.leafSize);
	// console.log(ans);
	// const trees = st.getTrees();
	// console.log(trees);

	// st.update(0, 1)
	// st.update(1, 2)
	// st.update(2, 3)
	// st.update(3, 4)
	// st.update(4, 5)
	// console.log(st.query(0, 1, 1, 0, st.leafSize))
	// console.log(st.query(0, 2, 1, 0, st.leafSize))
	// console.log(st.query(2, 4, 1, 0, st.leafSize))
	// console.log(st.query(4, 5, 1, 0, st.leafSize))
}

class SegmentTreeTessokuB58 {
	#_trees: number[];
	#_leafSize: number;

	get leafSize() {
		return this.#_leafSize
	}

	constructor(n: number) {
		this.#_leafSize = 1;
		while(this.#_leafSize < n) {
			this.#_leafSize *= 2;
		}

		const treeSize = this.#_leafSize * 2
		this.#_trees = Array(treeSize).fill(0)
	}

	public update(leafPos: number, leafValue: number): void {
		let childPos = this.#_leafSize + leafPos;
		this.#_trees[childPos] = leafValue;

		while (childPos > 1) {
			const parentPos = Math.floor(childPos / 2);
			const childLeftPos = parentPos * 2;
			const childRightPos = parentPos * 2+ 1;
			this.#_trees[parentPos] = Math.min(
				this.#_trees[childLeftPos], this.#_trees[childRightPos]
			);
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
		// 全部含まれる
		if(leafLeftPos <= segmentLeftPos && segmentRightPos <= leafRightPos) {
			return this.#_trees[segmentRootPos];
		}

		// 全部含まれない
		if(leafRightPos <= segmentLeftPos || segmentRightPos <= leafLeftPos) {
			return Number.MAX_SAFE_INTEGER;
		}

		const segmentMiddlePos = (segmentLeftPos + segmentRightPos) / 2;
		const childLeftValue = this.query(leafLeftPos, leafRightPos, segmentRootPos * 2, segmentLeftPos, segmentMiddlePos);
		const childRightValue = this.query(leafLeftPos, leafRightPos, segmentRootPos * 2 + 1, segmentMiddlePos, segmentRightPos);
		return Math.min(childLeftValue, childRightValue);
	}

	public getTrees() {
		return this.#_trees;
	}





}


mainTessokuB58();






