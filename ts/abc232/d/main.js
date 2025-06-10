class QueueAbc232d {
    #_inputs = [];
    #_outputs = [];
    push(x) {
        this.#_inputs.push(x);
    }
    pop() {
        while (this.#_inputs.length !== 0) {
            const value = this.#_inputs.pop();
            if (typeof value === "undefined")
                break;
            this.#_outputs.push(value);
        }
        if (this.#_outputs.length === 0) {
            return undefined;
        }
        else {
            return this.#_outputs.pop();
        }
    }
    size() {
        return this.#_inputs.length + this.#_outputs.length;
    }
}
const mainAbc232d = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    // const n = Number(stdins[0].trim());
    const [h, w] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    const grids = stdins.slice(1, h + 1).map((stdin) => {
        return stdin.trim().split("");
    });
    console.log(grids);
    const queue = new QueueAbc232d();
    queue.push([0, 0]);
    const dists = Array.from({ length: h }, () => Array(w).fill(Number.MIN_SAFE_INTEGER));
    dists[0][0] = 0;
    const ys = [1, 0];
    const xs = [0, 1];
    while (queue.size() !== 0) {
        const yxs = queue.pop();
        if (typeof yxs === "undefined")
            break;
        const [y, x] = yxs;
        const dist = dists[y][x];
        for (let i = 0; i < 2; i++) {
            const yNeighbor = y + ys[i];
            const xNeighbor = x + xs[i];
            // 探索済み
            // -
            // 範囲外
            if (yNeighbor >= h || xNeighbor >= w) {
                continue;
            }
            // 壁
            if (grids[yNeighbor][xNeighbor] === "#") {
                continue;
            }
            queue.push([yNeighbor, xNeighbor]);
            dists[yNeighbor][xNeighbor] = dist + 1;
        }
    }
    console.log(dists);
};
mainAbc232d();
//# sourceMappingURL=main.js.map