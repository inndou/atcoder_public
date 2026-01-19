
const mainTessokuA39 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0]);
	// const [n, m] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
	const mainQueue = new HeapTessokuA39<PriorityValuePair<number[]>>(
		(x, y) => x.priority - y.priority
	);

	for(let i = 0; i < n; i++) {
		const [l, r] = stdins[1 + i].split(" ").map(Number);
		// console.log(l, r)
		mainQueue.push({priority: r, value:[l, r]})
	}


	let rPre = 0
	let ans = 0;
	for(let i = 0; i < n; i++) {
		const result = mainQueue.pop();
		if(typeof result !== "undefined") {
			const {value: [l, r]} = result
			// console.log(l, r)
			if(l >= rPre) {
				rPre = r;
				ans++;
			}
		}
	}
	console.log(ans)
















	// const mainQueue = new Heap<PriorityValuePair<number[]>>(
	// 	(x, y) => x.priority - y.priority
	// );
	//
	// for(let i = 0; i < n; i++) {
	// 	const [l, r] = stdins[i + 1].split(" ").map(Number);
	// 	mainQueue.push({ priority: r, value: [l, r] })
	// }
	// let ans = 0;
	// // let lPre;
	// let rPre = 0;
	// while (mainQueue.size() !== 0) {
	// 	const priorityValuePair = mainQueue.pop()
	// 	if(typeof priorityValuePair === "undefined") {
	// 		break;
	// 	}
	// 	const {priority, value: [lCur, rCur]} = priorityValuePair;
	// 	if(rPre > lCur) {
	// 		continue;
	// 	} else {
	// 		ans++;
	// 	}
	// 	// lPre = lCur;
	// 	rPre = rCur;
	// }
	//
	// console.log(ans)





	// const heap = new Heap<PriorityValuePair<number>>(
	// 	(a, b) => a.priority - b.priority
	// );
	// for(let i = 0; i < n; i++) {
	// 	const [l, r] = stdins[i + 1].split(" ").map(Number);
	// 	heap.push({ priority: r, value: l});
	// }
	//
	// let stopTimePre = Number.MIN_SAFE_INTEGER;
	// let ans = 0;
	// while (true) {
	// 	const values = heap.pop()
	// 	if(typeof values === 'undefined') {
	// 		break;
	// 	}
	// 	let {priority: stopTime, value: startTime} =  values;
	//
	// 	if(stopTimePre <= startTime) {
	// 		stopTimePre = stopTime
	// 		ans++;
	// 	}
	// }
	// console.log(ans)
}

class HeapTessokuA39<T> {
	#_comparator
	#_heap: T[] = [];

	constructor(comparator: (x: T, y: T) => number) {
		this.#_comparator = comparator
	}

	// 新たな要素をヒープに追加し、ヒープ条件を満たすように調整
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

	/**
	 * 追加した値を取り出し、並び替え
	 * @private
	 */
	#bubbleUp(): void {
		// 追加した値の取り出し
		let pos = this.#_heap.length - 1;
		const value = this.#_heap[pos];
		// 並び替え
		while (pos > 0) {
			// 完全二分木
			// 一つ上の親の位置
			let parentPos = Math.floor((pos - 1) / 2);
			let parentValue = this.#_heap[parentPos];
			if (this.#_comparator(value, parentValue) >= 0) break;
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

interface PriorityValuePair<T> {
	priority: number;
	value: T;
}
mainTessokuA39();

// const priorityHeap = new Heap<PriorityValuePair<number>>(
// 	(a, b) => a.priority - b.priority // 優先度の小さい順に並ぶ最小ヒープ
// );
// priorityHeap.push({ priority: 10, value: 'A' });
// console.log(priorityHeap.pop());
//
// // 数値の最小ヒープ
// const minHeap = new Heap<number>((a, b) => a - b);
// minHeap.push(10);
// minHeap.push(5);
// minHeap.push(7);
//
// console.log(minHeap.pop());
// console.log(minHeap.pop());
// console.log(minHeap.pop());


