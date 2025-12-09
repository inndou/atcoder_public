

class HeapTessokuA73<T> {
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




const mainTessokuA73 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const graphs: number[][][] = Array.from({length: n}, () => []);
	for(let i = 0; i < m; i++) {
		let [a, b, c, d] = stdins[i + 1].trim().split(" ").map(Number);
		a--; b--;
		graphs[a].push([b, c * 10000 -d, []])
		graphs[b].push([a, c * 10000 -d, []])
	}

	const queue = new HeapTessokuA73<PriorityValuePair<number[]>>(
		(x, y) => {
		return x.priority - y.priority;
	});
	queue.push({priority: 0, value: [0, 0, 0]})
	const dists = Array(n).fill(Number.MAX_SAFE_INTEGER)
	dists[0] = 0;
	const visiteds = Array(n).fill(false);

	while (queue.size() !== 0) {
		const priorityValuePairs = queue.pop();
		if(typeof priorityValuePairs === "undefined") {
			throw new Error("priorityValuePairs is undefined.")
		}
		const {priority, value: [node, dist, tree]} = priorityValuePairs;

		if(visiteds[node]) {
			continue;
		}
		visiteds[node] = true;

		for(const [neighborNode, neighborDist, neighborTree] of graphs[node]) {
			// 距離
			if(dists[neighborNode] <= dist + neighborDist) {
				continue;
			}

			queue.push({priority: dist + neighborDist, value: [neighborNode, dist + neighborDist, neighborTree]})
			dists[neighborNode] = dist + neighborDist;
		}
	}

	const a = Math.ceil(dists[n - 1] / 10000);
	const b = (a * 10000 - dists[n - 1])
	console.log(a, b);
}

mainTessokuA73();
