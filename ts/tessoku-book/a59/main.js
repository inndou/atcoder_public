class SegmentTreeTessokuA59 {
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
}
const mainTessokuA59 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, q] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    const segmentTree = new SegmentTreeTessokuA59(n);
    stdins.slice(1, q + 1).map((stdin) => {
        const queries = stdin.trim().split(" ").map(Number);
        if (queries[0] === 1) {
            const pos = queries[1] - 1;
            const x = queries[2];
            segmentTree.update(pos, x);
        }
        else if (queries[0] === 2) {
            const l = queries[1] - 1;
            const r = queries[2];
            let value = segmentTree.query(l, r, 1, 0, segmentTree.leafSize);
            console.log(value);
        }
    });
};
mainTessokuA59();
//# sourceMappingURL=main.js.map