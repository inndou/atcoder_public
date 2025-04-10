class Heap<T> {
    #_comparator
    #_heap: T[] = [];

    constructor(comparator: (a: T, b: T) => number) {
        this.#_comparator = comparator
    }

    // 新たな要素を最後尾に追加し、ヒープ条件に合うように上昇させる
    public push(value: T): void {
        this.#_heap.push(value);

        this.#bubbleUp();
    }

    /**
     * @returns 値
     */
    public pop(): T | undefined {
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

    /*
     * ヒープ条件に合うように上昇させる
     * @private
     */
    #bubbleUp(): void {
        let childPos = this.#_heap.length - 1;
        const childValue = this.#_heap[childPos];
        while (childPos > 0) { // 根に行くまで
            // 完全二分木類似(0-indexed)
            let parentPos = Math.floor((childPos - 1) / 2);
            let parentValue = this.#_heap[parentPos];

            // ヒープ条件により比較
            if (this.#_comparator(childValue, parentValue) >= 0) break;

            // 親子の値を入れ替えて上昇
            this.#_heap[parentPos] = childValue;
            this.#_heap[childPos] = parentValue;

            childPos = parentPos;
            // childValueは一貫してものが上昇していく
        }
    }

    /**
     * 先頭の値を取り出し、並び替え
     * @private
     */
    #bubbleDown(): void {
        // 先頭の値の取り出し
        let pos = 0;
        const value = this.#_heap[0];
        const length = this.#_heap.length;
        // 並び替え
        while (true) {
            let leftChildIndex = 2 * pos + 1;
            let rightChildIndex = 2 * pos + 2;
            let swapIndex: number | null = null;

            if (leftChildIndex < length) {
                let leftChild = this.#_heap[leftChildIndex];
                if (this.#_comparator(leftChild, value) < 0) {
                    swapIndex = leftChildIndex;
                }
            }

            if (rightChildIndex < length) {
                let rightChild = this.#_heap[rightChildIndex];
                if (
                    (swapIndex === null && this.#_comparator(rightChild, value) < 0) ||
                    (swapIndex !== null && this.#_comparator(rightChild, this.#_heap[swapIndex]) < 0)
                ) {
                    swapIndex = rightChildIndex;
                }
            }

            if (swapIndex === null) break;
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
    public size(): number {
        return this.#_heap.length;
    }

    /**
     * 先頭の値を削除しないで表示
     * @returns
     */
    front(): T | undefined {
        if(this.#_heap.length > 0) {
            return this.#_heap[0];
        }
        return undefined;
    }

}

// 数値の最小ヒープ
const minHeap = new Heap<number>((a, b) => a - b);
minHeap.push(10);
minHeap.push(5);
minHeap.push(7);

console.log(minHeap.pop());
console.log(minHeap.pop());
console.log(minHeap.pop());

// 優先順位付きの最小ヒープ
interface PriorityValuePair<T> {
    priority: number;
    value: T;
}

const priorityMinHeap = new Heap<PriorityValuePair<string>>(
    (a, b) => a.priority - b.priority
);

priorityMinHeap.push({ priority: 10, value: 'A' });
priorityMinHeap.push({ priority: 5, value: 'B' });
priorityMinHeap.push({ priority: 7, value: 'C' });
console.log(priorityMinHeap.pop());
console.log(priorityMinHeap.pop());
console.log(priorityMinHeap.pop());
