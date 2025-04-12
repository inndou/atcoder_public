class SegmentTree {
	#_size: number;
	// #_trees: number[];

	public getSize() {
		return this.#_size;
	}

	public constructor(n: number) {
		this.#_size = 1;

		while (this.#_size < n) { // TODO イコールはいらない？
			this.#_size *= 2;
		}
	}

	public update(leafPos: number, leafValue: number) {
		// 0-indexed
		let nodePos: number = leafPos + this.#_size - 1;

	}

}


const mainTessokuA58 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, q] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	for(let i = 0; i < q; i++) {
		const queries = stdins[q + 1].trim().split(" ").map(Number);

		if(queries[0] === 1) {
			const pos = queries[1];
			const x = queries[2];
		} else {
			const l = queries[1];
			const r = queries[2];
		}
	}

}

mainTessokuA58();
