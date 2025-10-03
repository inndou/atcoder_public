class BinaryIndexedTreeChokudaiS001 {
    #_n;
    #_trees;
    constructor(n) {
        let i = 0;
        while (i < n) {
            i += 2;
        }
        this.#_n = i;
        this.#_trees = Array(this.#_n + 1).fill(0);
    }
    add(pos, value) {
        for (let i = pos; i <= this.#_n; i += -i & i) {
            this.#_trees[i] = value;
        }
    }
    sum(pos) {
        let value = 0;
        for (let i = pos; i > 0; i -= -i & i) {
            value += this.#_trees[i];
        }
        return value;
    }
}
const mainChokudaiS001 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    //	const [n, m] = stdins[0].trim().split(" ").map(Number);
    const as = stdins[1].trim().split(" ").map(Number);
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    // console.log(as)
    const bid = new BinaryIndexedTreeChokudaiS001(n);
    bid.add(0, 1);
    // bid.add(1, 1)
    // bid.add(2, 1)
    // bid.add(3, 1)
    // bid.add(4, 1)
    // bid.add(5, 1)
    // bid.add(6, 1)
    // bid.add(7, 1)
    // console.log(bid.sum(0))
    // console.log(bid.sum(1))
    // console.log(bid.sum(2))
    // console.log(bid.sum(3))
    // console.log(bid.sum(4))
    // console.log(bid.sum(5))
    // console.log(bid.sum(6))
    // console.log(bid.sum(7))
};
mainChokudaiS001();
//# sourceMappingURL=main.js.map