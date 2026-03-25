class SegmentTreeTessokuA76 {
    #_leafSize;
    #_trees;
    get leafSize() {
        return this.#_leafSize;
    }
    constructor(n) {
        this.#_leafSize = 1;
        while (this.#_leafSize < n) {
            this.#_leafSize *= 2;
        }
        const treeSize = this.#_leafSize * 2;
        this.#_trees = Array(treeSize).fill(0);
    }
    update(leafPos, leafValue) {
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
    query(leafLeftPos, leafRightPos, segmentRootPos, segmentLeftPos, segmentRightPos) {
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
    get trees() {
        return this.#_trees;
    }
}
function bisectLeftTessokuA76(array, target) {
    let ok = -1;
    let ng = array.length;
    while (ng - ok > 1) {
        const mid = Math.floor((ok + ng) / 2);
        if (mid < target) {
            ok = mid;
        }
        else {
            ng = mid;
        }
    }
    return ok + 1;
}
function bisectRightTessokuA76(array, target) {
    let ok = -1;
    let ng = array.length;
    while (ng - ok > 1) {
        const mid = Math.floor((ok + ng) / 2);
        if (mid <= target) {
            ok = mid;
        }
        else {
            ng = mid;
        }
    }
    return ok + 1;
}
const mainTessokuA76 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, w, l, r] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    const mod = 1_000_000_007;
    let xs = stdins[1].trim().split(" ").map(Number);
    xs.push(w);
    console.log(xs);
    // for(let i = 0; i < n; i++){
    for (let i = 3; i < 4; i++) { // TODO
        const x = xs[i];
        const leftValue = x - r;
        const rightValue = x - l;
        const leftPos = bisectRightTessokuA76(xs, leftValue) - 1;
        const rightPos = bisectLeftTessokuA76(xs, rightValue);
        console.log(leftValue, leftPos, rightValue, rightPos);
    }
};
mainTessokuA76();
// const mainTessokuA76 = () => {
// 	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
// 	const stdins = stdin.split("\n");
// //	const n = Number(stdins[0].trim());
// 	const [n, w, l, r] = stdins[0].trim().split(" ").map(Number);
// //	const as = stdins[0].trim().split(" ");
// //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
// //		return stdin.trim();
// //	});
//
// 	const mod = 1_000_000_007
//
// 	let xs = stdins[1].trim().split(" ").map(Number);
// 	const dps = Array(n + 2).fill(0)
// 	dps[0] = 1
// 	xs = [0, ...xs, w]
// 	let startPos = 0;
// 	let startDist = 0;
// 	for(let i = 1; i <= n + 1; i++) {
// 		startPos = i - 1;
// 		startDist = xs[startPos];
//
// 		const leftPos = bisectLeftTessokuA76(xs, startDist + l);
// 		const rightPos = bisectRightTessokuA76(xs, startDist + r) - 1;
//
// 		for(let j = leftPos; j <= rightPos; j++) {
// 			dps[j] = (dps[j] + dps[i - 1]) % mod
// 		}
// 		// console.log(startDist + l, startDist + r)
// 		// console.log(leftPos, rightPos)
// 		// console.log(dps)
// 	}
// 	console.log(dps[n + 1])
// }
// mainTessokuA76();
// const bisectLeftTessokuA76 = (array: number[], target: number): number => {
// 	let ok = -1
// 	let ng = array.length
// 	while(ng - ok > 1) {
// 		const mid = Math.floor((ng + ok) / 2);
// 		if(array[mid] < target) {
// 			ok = mid;
// 		} else {
// 			ng = mid
// 		}
// 	}
//
// 	return ++ok;
// }
// const bisectRightTessokuA76 = (array: number[], target: number): number => {
// 	let ok = -1
// 	let ng = array.length
// 	while(ng - ok > 1) {
// 		const mid = Math.floor((ng + ok) / 2);
// 		if(array[mid] <= target) {
// 			ok = mid;
// 		} else {
// 			ng = mid
// 		}
// 	}
//
// 	return ++ok;
// }
//# sourceMappingURL=main.js.map