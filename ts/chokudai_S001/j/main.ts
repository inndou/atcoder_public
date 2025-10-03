class BinaryIndexedTreeChokudaiS001 {
	#_n: number;
	#_trees: number[];

	constructor(n: number) {
		let i = 1;
		while (i < n) {
			i *= 2;
		}
		this.#_n = i;

		this.#_trees = Array(this.#_n + 1).fill(0);
	}

	public add(pos: number, value: number): void {
		for(let i = pos + 1; i <= this.#_n; i += -i  & i) {
			this.#_trees[i] += value;
		}
		// console.log(this.#_trees);
	}
	public sum(pos: number): number {
		let value: number = 0;
		for(let i = pos + 1; i > 0; i -= -i  & i) {
			value += this.#_trees[i];
		}
		return value;
	}


}


const mainChokudaiS001 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	// console.log(as)
	const bid = new BinaryIndexedTreeChokudaiS001(n);
	let ans = 0;
	as.forEach((a: number, index: number) => {
		ans += index - bid.sum(a - 1);
		// console.log(a - 1, bid.sum(a - 1));
		// console.log(a)
		// console.log(bid.sum(a - 1))
		bid.add(a - 1, 1)
	});
	console.log(ans)



}

mainChokudaiS001();
