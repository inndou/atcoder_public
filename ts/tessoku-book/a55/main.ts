
class BinaryIndexedTreeTessokuA55 {
	#_n: number;
	#_trees: number[];

	constructor(n: number) {
		let x = 1;
		while (x < n) {
			x *= 2;
		}
		this.#_n = x;
		this.#_trees = Array(x + 1).fill(0);
	}

	public add(pos: number, value: number) {
		for(let index = pos + 1; index <= this.#_n; index += -index & index) {
			this.#_trees[index] += value;
		}
		console.log(this.#_trees)
	}

	public sum(pos: number): number {
		let sum = 0;
		for(let index = pos; index > 0; index -= -index & index) {
			sum += this.#_trees[index]
		}
		return sum;
	}
}



const mainTessokuA55 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const q = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const bit = new BinaryIndexedTreeTessokuA55(8)
	bit.add(0, 1);
	bit.add(1, 1);
	bit.add(2, 1);
	bit.add(3, 1);
	bit.add(4, 1);
	bit.add(5, 1);
	bit.add(6, 1);
	bit.add(7, 1);
	console.log(bit.sum(0));
	console.log(bit.sum(1));
	console.log(bit.sum(2));
	console.log(bit.sum(3));
	console.log(bit.sum(4));
	console.log(bit.sum(5));
	console.log(bit.sum(6));
	console.log(bit.sum(7));
	//
	// for(let i = 0; i < q; i++) {
	// 	const [query, x] = stdins[1 + q].trim().split(" ").map(Number);
	// 	if(query === 1) {
	//
	// 	} else if(query === 2) {
	//
	// 	} else {
	//
	// 	}
	// }

}

mainTessokuA55();
