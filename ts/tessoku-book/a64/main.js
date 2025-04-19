class HeapTessokuA64 {
    #_heaps = [];
    // public constructor() {
    //
    // }
    push(x) {
        this.#_heaps.push(x);
    }
    bubbleUp() {
        let childPos = this.#_heaps.length - 1;
        const childValue = this.#_heaps[childPos];
        while (childPos > 0) {
            const parentPos = Math.floor((childPos - 1) / 2);
            const parentValue = this.#_heaps[parentPos];
            if (parentValue[0] < childValue[0])
                break;
            this.#_heaps[childPos] = parentValue;
            this.#_heaps[parentPos] = childValue;
            childPos = parentPos;
        }
    }
    pop() {
        if (this.#_heaps.length === 0) {
            return undefined;
        }
        const front = this.#_heaps[0];
        const back = this.#_heaps.pop();
        if (this.#_heaps.length !== 0 && typeof back !== "undefined") {
            this.#_heaps[0] = back;
            this.#bubbleDown();
        }
        return front;
    }
    #bubbleDown() {
        let parentPos = 0;
        let parentValue = this.#_heaps[parentPos];
        while (true) {
            let childLeftPos = parentPos * 2 + 1;
            let childRightPos = parentPos * 2 + 2;
            let childPos = null;
            if (childLeftPos < this.#_heaps.length && this.#_heaps[childLeftPos][0] < parentValue[0]) {
                childPos = childLeftPos;
            }
            if ((childPos === null && childRightPos < this.#_heaps.length && this.#_heaps[childRightPos][0] < parentValue[0])
                || (childRightPos < this.#_heaps.length && this.#_heaps[childRightPos][0] < this.#_heaps[childLeftPos][0])) {
                childPos = childRightPos;
            }
            if (childPos === null)
                break;
            this.#_heaps[parentPos] = this.#_heaps[childPos];
            this.#_heaps[childPos] = parentValue;
            parentPos = childPos;
        }
    }
    getSize() {
        return this.#_heaps.length;
    }
}
const mainTessokuA64 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, m] = stdins[0].trim().split(" ").map(Number);
    // const as = stdins[0].trim().split(" ");
    // const as = stdins.slice(1, n + 1).map((stdin: string) => {
    // 	return stdin.trim();
    // });
    const graphs = Array.from({ length: n }, () => ({}));
    for (let i = 0; i < m; i++) {
        const [a, b, c] = stdins[i + 1].trim().split(" ");
        graphs[a - 1][b - 1] = c;
    }
    const heap = new HeapTessokuA64();
    heap.push([0, 0]);
    const visiteds = Array(n).fill(false);
    // visiteds[0] = true;
    const dists = Array(n).fill(Number.MAX_SAFE_INTEGER);
    dists[0] = 0;
    while (heap.getSize() > 0) {
        const values = heap.pop();
        if (typeof values === "undefined") {
            break;
        }
        const [dist, node] = values;
        if (visiteds[node])
            continue;
        visiteds[node] = true;
        for (const [neighborNode, neighborDist] of Object.entries(graphs[node])) {
            // 距離
            if (dist + neighborDist < dists[Number(neighborNode)]) {
                continue;
            }
            heap.push([dist + neighborDist, Number(neighborNode)]);
            dists[Number(neighborNode)] = dist + neighborDist;
        }
    }
    for (const v of dists) {
        console.log(v);
    }
    // const heap = new HeapTessokuA64();
    // heap.push([1, 3]);
    // heap.push([3, 2]);
    // heap.push([2, 7]);
    // heap.push([5, 1]);
    // console.log(heap.pop());
    // console.log(heap.pop());
    // console.log(heap.pop());
    // console.log(heap.pop());
};
mainTessokuA64();
//# sourceMappingURL=main.js.map