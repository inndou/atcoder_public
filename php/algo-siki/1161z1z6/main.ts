
class Heap<T> {
    #_comparator
    #_heaps: T[] = [];

    constructor(comparator: (a: T, b: T) => number) {
        this.#_comparator = comparator
    }

    // 新たな要素を最後尾に追加し、ヒープ条件に合うように上昇させる
    public push(value: T): void {
        this.#_heaps.push(value);

        this.#bubbleUp();
    }

    /**
     * @returns 値
     */
    public pop(): T | undefined {
        // 0ときはundefined
        if (this.#_heaps.length === 0) {
            return undefined;
        }

        // 先頭の値を掃除し、最後尾の値を先頭に移動
        const front = this.#_heaps[0];
        const back = this.#_heaps.pop();

        // 最後の1つのときは先頭の値を掃除し、最後尾の値を先頭に移動した場合、空にならなくなるのでスキップ
        // ( back !== undefined は当然であり、typescriptの型推定を補完するためだけ )
        if (this.#_heaps.length > 0 && back !== undefined) {
            this.#_heaps[0] = back;
            this.#bubbleDown();
        }
        return front;
    }

    /*
     * ヒープ条件に合うように上昇させる
     * @private
     */
    #bubbleUp(): void {
        // 初期値
        let childPos = this.#_heaps.length - 1;
        const childValue = this.#_heaps[childPos];

        while (childPos > 0) { // 根に行くまで
            // 完全二分木類似(0-indexed)
            let parentPos = Math.floor((childPos - 1) / 2);
            let parentValue = this.#_heaps[parentPos];

            // ヒープ条件により比較
            if (this.#_comparator(childValue, parentValue) >= 0) break;

            // 親子の値を入れ替えて上昇
            this.#_heaps[parentPos] = childValue;
            this.#_heaps[childPos] = parentValue;

            childPos = parentPos;
            // childValueは一貫してものが上昇していく
        }
    }

    /**
     * ヒープ条件に合うように下降させる
     * @private
     */
    #bubbleDown(): void {
        // 初期値
        let parentPos = 0;
        const parentValue = this.#_heaps[0];

        while (true) { // 葉に行くまで
            // 完全二分木類似(0-indexed)
            let childLeftPos = 2 * parentPos + 1;
            let childRightPos = 2 * parentPos + 2;

            // ヒープ条件により比較
            let childPos: number | null = null;
            // 左右の子のより条件に適した方を採用
            if (childLeftPos in this.#_heaps) {  // bubbleUpのときのように0に収束しないのでwhileではなくこちらでチェック
                let childLeftValue = this.#_heaps[childLeftPos];
                if (this.#_comparator(childLeftValue, parentValue) < 0) {
                    childPos = childLeftPos;
                }
            }

            if (childRightPos in this.#_heaps) {
                let childRightValue = this.#_heaps[childRightPos];
                if (
                    (childPos === null && this.#_comparator(childRightValue, parentValue) < 0) ||
                    (childPos !== null && this.#_comparator(childRightValue, this.#_heaps[childPos]) < 0)
                ) {
                    childPos = childRightPos;
                }
            }

            if (childPos === null) break;

            // 親子の値を入れ替えて下降
            this.#_heaps[parentPos] = this.#_heaps[childPos];
            this.#_heaps[childPos] = parentValue;

            parentPos = childPos;
            // childValueは同じものが下降していく
        }
    }

    /**
     * ヒープの要素数
     * @returns
     */
    public size(): number {
        return this.#_heaps.length;
    }

    /**
     * 先頭の値を削除しないで表示
     * @returns
     */
    front(): T | undefined {
        if(this.#_heaps.length > 0) {
            return this.#_heaps[0];
        }
        return undefined;
    }

    /**
     * 末尾の値を削除しないで表示
     * @returns
     */
    back(): T | undefined {
        if(this.#_heaps.length > 0) {
            return this.#_heaps[this.#_heaps.length - 1];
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
console.log(minHeap.front())
console.log(minHeap.back())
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
console.log(priorityMinHeap.front())
console.log(priorityMinHeap.back())
console.log(priorityMinHeap.pop());
console.log(priorityMinHeap.pop());
