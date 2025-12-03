class HeapTessokuA73 {
    #_comparator;
    #_heap = [];
    constructor(comparator) {
        this.#_comparator = comparator;
    }
    // 新たな要素をヒープに追加し、ヒープ条件を満たすように調整
    push(value) {
        this.#_heap.push(value);
        this.#bubbleUp();
    }
    /**
     * @returns 値
     */
    pop() {
        if (this.#_heap.length === 0) {
            return undefined;
        }
        // 先頭の値を取り出し、最後尾の値を先頭に移動
        const front = this.#_heap[0];
        const back = this.#_heap.pop();
        // 並び替え
        if (this.#_heap.length > 0 && back !== undefined) {
            this.#_heap[0] = back;
            this.#bubbleDown();
        }
        return front;
    }
    /**
     * 追加した値を取り出し、並び替え
     * @private
     */
    #bubbleUp() {
        // 追加した値の取り出し
        let pos = this.#_heap.length - 1;
        const value = this.#_heap[pos];
        // 並び替え
        while (pos > 0) {
            // 完全二分木
            // 一つ上の親の位置
            let parentPos = Math.floor((pos - 1) / 2);
            let parentValue = this.#_heap[parentPos];
            if (this.#_comparator(value, parentValue) >= 0)
                break;
            // 一つ上の親の位置の値と入れ替え
            this.#_heap[parentPos] = value;
            this.#_heap[pos] = parentValue;
            pos = parentPos;
        }
    }
    /**
     * 先頭の値を取り出し、並び替え
     * @private
     */
    #bubbleDown() {
        // 先頭の値の取り出し
        let pos = 0;
        const value = this.#_heap[0];
        const length = this.#_heap.length;
        // 並び替え
        while (true) {
            let leftChildIndex = 2 * pos + 1;
            let rightChildIndex = 2 * pos + 2;
            let swapIndex = null;
            if (leftChildIndex < length) {
                let leftChild = this.#_heap[leftChildIndex];
                if (this.#_comparator(leftChild, value) < 0) {
                    swapIndex = leftChildIndex;
                }
            }
            if (rightChildIndex < length) {
                let rightChild = this.#_heap[rightChildIndex];
                if ((swapIndex === null && this.#_comparator(rightChild, value) < 0) ||
                    (swapIndex !== null && this.#_comparator(rightChild, this.#_heap[swapIndex]) < 0)) {
                    swapIndex = rightChildIndex;
                }
            }
            if (swapIndex === null)
                break;
            // swap
            this.#_heap[pos] = this.#_heap[swapIndex];
            this.#_heap[swapIndex] = value;
            pos = swapIndex;
        }
    }
    /**
     * ヒープの要素数
     * @returns
     */
    size() {
        return this.#_heap.length;
    }
    /**
     * 先頭の値を削除しないで表示
     * @returns
     */
    front() {
        if (this.#_heap.length > 0) {
            return this.#_heap[0];
        }
        return undefined;
    }
}
const mainTessokuA73 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    //	const n = Number(stdins[0].trim());
    const [n, m] = stdins[0].trim().split(" ").map(Number);
    //	const as = stdins[0].trim().split(" ");
    //	const as = stdins.slice(1, n + 1).map((stdin: string) => {
    //		return stdin.trim();
    //	});
    const graphs = Array.from({ length: n }, () => []);
    for (let i = 0; i < m; i++) {
        let [a, b, c, d] = stdins[0].trim().split(" ").map(Number);
        a--;
        b--;
        graphs[a].push([b, c * 100000 - d, d]);
        graphs[b].push([a, c * 100000 - d, d]);
    }
    const queue = new HeapTessokuA73((x, y) => {
        return x.priority - y.priority;
    });
    queue.push({ priority: 0, value: [0, 0, 0] });
    const dists = Array(n).fill(Number.MAX_SAFE_INTEGER);
    dists[0] = 0;
    const visiteds = Array(n).fill(false);
    while (queue.size() !== 0) {
        const priorityValuePairs = queue.pop();
        if (typeof priorityValuePairs === "undefined") {
            throw new Error("priorityValuePairs is undefined.");
        }
        const { priority, value: [node, dist, tree] } = priorityValuePairs;
        if (visiteds[node]) {
            continue;
        }
        visiteds[node] = true;
        for (const [neighborNode, neighborDist, neighborTree] of graphs[node]) {
            console.log(dists[neighborNode], dist, neighborDist);
            // 距離
            if (dists[neighborNode] <= dist + neighborDist) {
                continue;
            }
            queue.push({ priority: 0, value: [neighborNode, dist + neighborDist, neighborTree] });
            dists[neighborNode] = dist + neighborDist;
        }
    }
    console.log(dists);
};
mainTessokuA73();
//# sourceMappingURL=main.js.map