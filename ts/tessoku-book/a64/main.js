class HeapTessokuA64 {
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
const mainTessokuA64 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const [n, m] = stdins[0].trim().split(" ").map(Number);
    const graphs = Array.from({ length: n }, () => []);
    for (let i = 0; i < m; i++) {
        let [a, b, c] = stdins[i + 1].trim().split(" ").map(Number);
        a--;
        b--;
        graphs[a].push([b, c]);
        graphs[b].push([a, c]);
    }
    const queue = new HeapTessokuA64((x, y) => x.priority - y.priority);
    queue.push({ priority: 0, value: [0, 0] });
    const dists = Array(n).fill(Number.MAX_SAFE_INTEGER);
    dists[0] = 0;
    const visiteds = Array(n).fill(false);
    while (queue.size() !== 0) {
        const pair = queue.pop();
        if (typeof pair === "undefined") {
            continue;
        }
        const { value: [node, priority] } = pair;
        const dist = dists[node];
        if (visiteds[node]) {
            continue;
        }
        visiteds[node] = true;
        for (let i = 0; i < graphs[node].length; i++) {
            const [neighborNode, neighborDist] = graphs[node][i];
            // 距離
            if (dists[neighborNode] <= dist + neighborDist) {
                continue;
            }
            dists[neighborNode] = dist + neighborDist;
            queue.push({ priority: dist + neighborDist, value: [neighborNode, dist + neighborDist] });
        }
    }
    console.log(dists);
    // const graphs: Record<number, number>[] = Array.from({length: n}, (): Record<number, number> => ({}))
    // for(let i = 0; i < m; i++) {
    // 	const [a, b, c] = stdins[i + 1].trim().split(" ");
    // 	graphs[a - 1][b - 1] = Number(c);
    // 	graphs[b - 1][a - 1] = Number(c);
    // }
    //
    // const heap = new HeapTessokuA64();
    // heap.push([0, 0]);
    // const visiteds: boolean[] = Array(n).fill(false);
    // const dists: number[] = Array(n).fill(Number.MAX_SAFE_INTEGER);
    // dists[0] = 0;
    //
    // while (heap.getSize() > 0) {
    // 	const values = heap.pop()
    // 	if(typeof values === "undefined") {
    // 		break;
    // 	}
    // 	const [dist, node] = values;
    //
    // 	if(visiteds[node]) continue;
    // 	visiteds[node] = true;
    //
    // 	for(const [neighborNode, neighborDist] of Object.entries(graphs[node])) {
    // 		// 距離
    // 		if(Number(dist) + Number(neighborDist) >= dists[Number(neighborNode)]) {
    // 			continue;
    // 		}
    //
    // 		heap.push([Number(dist) + Number(neighborDist), Number(neighborNode)]);
    // 		dists[Number(neighborNode)] = Number(dist) + Number(neighborDist);
    // 	}
    // }
    //
    // for(const v of dists) {
    // 	console.log(v);
    // }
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