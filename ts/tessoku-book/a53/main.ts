
class HeapTessokuA53 {
	#_heaps: number[] = [];


	public push(x: number	): void {
		this.#_heaps.push(x);

		this.#bubbleUp();
	}

	#bubbleUp() {
		let childPos = this.#_heaps.length - 1;
		const childValue = this.#_heaps[childPos];

		while (childPos > 0) {
			const parentPos = (childPos - 1) / 2;
			const parentValue = this.#_heaps[parentPos];

			if(parentValue < childValue) break;

			this.#_heaps[parentPos] = childValue;
			this.#_heaps[childPos] = parentValue;

			childPos = parentPos;
		}
	}

	public pop(): number | undefined {
		if(this.#_heaps.length === 0) {
			return undefined;
		}
		const front = this.#_heaps[0];
		const back = this.#_heaps.pop();

		if(this.#_heaps.length > 0 && typeof back !== "undefined") {
			this.#_heaps[0] = back;
			this.#bubbleDown();
		}

		return front;
	}
	#bubbleDown() {
		const parentPos = 0;
		const parentValue = this.#_heaps[0];

		while (true) {
			const childLeftPos = parentPos * 2 + 1;
			const childRightPos = parentPos * 2 + 2;

			

		}

	}

	public getHeap() {
		return this.#_heaps;
	}
}



const mainTessokuA53 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());

	const heap = new HeapTessokuA53();
	for(let i = 0; i < n; i++) {
		const queries = stdins[i + 1].trim().split(" ").map(Number);
		if(queries[0] == 1) {
			const x = queries[1];
			heap.push(x);
		} else {
			console.log(heap.getHeap())

		}
	}
}

mainTessokuA53();
