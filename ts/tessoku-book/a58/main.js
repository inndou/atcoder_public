class SegmentTree {
    #_leafSize;
    #_trees;
    getSize() {
        return this.#_leafSize;
    }
    constructor(n) {
        this.#_leafSize = 1;
        while (this.#_leafSize < n) { // TODO イコールはいらない？
            this.#_leafSize *= 2;
        }
        const treeSize = this.#_leafSize * 2 - 1; // TODO
        this.#_trees = [...Array(treeSize + 1).keys()].map(x => x + 1);
    }
    update(leafPos, leafValue) {
        // 0-indexed
        let treePos = leafPos + this.#_leafSize - 1;
        this.#_trees[treePos] = leafValue;
        while (treePos > 1) { // TODO 1-indexed
            treePos = treePos / 2;
            this.#_trees[treePos] = Math.max(this.#_trees[treePos * 2]), this.#_trees[treePos];
        }
    }
    query(left, right, start, last, key) {
        if (right <= start || last <= left) {
            return Number.MIN_SAFE_INTEGER;
        }
        if (left <= start && last <= right) {
            return this.#_trees[key];
        }
        const middle = (start + last) / 2;
        const leftValue = this.query(left, right, start, middle, key * 2);
        const rightValue = this.query(left, right, middle, last, key * 2 + 1);
        return Math.max(leftValue, rightValue);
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
    for (let i = 0; i < q; i++) {
        const queries = stdins[q + 1].trim().split(" ").map(Number);
        if (queries[0] === 1) {
            const pos = queries[1];
            const x = queries[2];
        }
        else {
            const l = queries[1];
            const r = queries[2];
        }
    }
};
mainTessokuA58();
//# sourceMappingURL=main.js.map