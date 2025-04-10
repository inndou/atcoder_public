class HeapTessokuA53 {
    #_heaps = [];
    push(x) {
        this.#_heaps.push(x);
        this.#bubbleUp();
    }
    #bubbleUp() {
        let childPos = this.#_heaps.length - 1;
        const childValue = this.#_heaps[childPos];
        while (childPos > 0) {
            const parentPos = (childPos - 1) / 2;
            const parentValue = this.#_heaps[parentPos];
            if (parentValue < childValue)
                break;
            this.#_heaps[parentPos] = childValue;
            this.#_heaps[childPos] = parentValue;
            childPos = parentPos;
        }
    }
    pop() {
        if (this.#_heaps.length === 0) {
            return undefined;
        }
        const front = this.#_heaps[0];
        const back = this.#_heaps.pop();
        if (this.#_heaps.length > 0 && typeof back !== "undefined") {
            this.#_heaps[0] = back;
            this.#bubbleDown();
        }
        return front;
    }
    // #bubbleDown(): void {
    // 	// 初期値
    // 	let parentPos = 0;
    // 	const parentValue = this.#_heaps[0];
    //
    // 	while (true) { // 葉に行くまで
    // 		// 完全二分木類似(0-indexed)
    // 		let childLeftPos = 2 * parentPos + 1;
    // 		let childRightPos = 2 * parentPos + 2;
    //
    // 		// ヒープ条件により比較
    // 		let childPos: number | null = null;
    // 		// 左右の子のより条件に適した方を採用
    // 		if (childLeftPos in this.#_heaps) {  // bubbleUpのときのように0に収束しないのでwhileではなくこちらでチェック
    // 			let childLeftValue = this.#_heaps[childLeftPos];
    // 			if (parentValue > childLeftValue) {
    // 				childPos = childLeftPos;
    // 			}
    // 		}
    //
    // 		if (childRightPos in this.#_heaps) {
    // 			let childRightValue = this.#_heaps[childRightPos];
    // 			if (
    // 				(childPos === null && parentValue > childRightValue) ||
    // 				(childPos !== null && this.#_heaps[childPos] > childRightValue)
    // 			) {
    // 				childPos = childRightPos;
    // 			}
    // 		}
    //
    // 		if (childPos === null) break;
    //
    // 		// 親子の値を入れ替えて下降
    // 		this.#_heaps[parentPos] = this.#_heaps[childPos];
    // 		this.#_heaps[childPos] = parentValue;
    //
    // 		parentPos = childPos;
    // 		// childValueは同じものが下降していく
    // 	}
    // }
    #bubbleDown() {
        let parentPos = 0;
        const parentValue = this.#_heaps[0];
        while (true) {
            let childPos = null;
            const childLeftPos = parentPos * 2 + 1;
            const childLeftValue = this.#_heaps[childLeftPos];
            if (childLeftPos in this.#_heaps && parentValue > childLeftValue) {
                childPos = childLeftValue;
            }
            const childRightPos = parentPos * 2 + 2;
            const childRightValue = this.#_heaps[childRightPos];
            if (childPos === null && childRightPos in this.#_heaps && parentValue > childRightValue) {
                childPos = childRightValue;
            }
            if (childPos === null)
                break;
            this.#_heaps[parentPos] = childPos;
            this.#_heaps[childPos] = parentPos;
            parentPos = childPos;
        }
    }
    front() {
        if (this.#_heaps.length === 0) {
            return undefined;
        }
        return this.#_heaps[0];
    }
    getHeap() {
        return this.#_heaps;
    }
}
const mainTessokuA53 = () => {
    const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
    const stdins = stdin.split("\n");
    const n = Number(stdins[0].trim());
    const heap = new HeapTessokuA53();
    for (let i = 0; i < n; i++) {
        const queries = stdins[i + 1].trim().split(" ").map(Number);
        if (queries[0] == 1) {
            const x = queries[1];
            heap.push(x);
            if (queries[0] == 2) {
                console.log(heap.front());
            }
            else {
                heap.pop();
            }
        }
    }
    mainTessokuA53();
};
//# sourceMappingURL=main.js.map