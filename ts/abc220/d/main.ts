
class QueueTessokuAbc220d {
	#_input: bigint[] = [];
	#_output: bigint[] = [];

	public push(x: bigint) {
		this.#_input.push(x);
	}

	public pop() {
		let value = this.#_input.pop();
		while (typeof value !== "undefined" ) {
			this.#_output.push(value);
			value = this.#_input.pop();
		}
		if(this.#_output.length > 0) {
			return this.#_output.pop()
		}

		return undefined;
	}

	public isEmpty() {
		return this.#_input.length === 0 && this.#_output.length === 0
	}
}



const mainTessokuAbc220d= () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(BigInt);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const queue = new QueueTessokuAbc220d()
	as.forEach((a: bigint)=> {
		queue.push(a);
	});

	const mod = 998244353n;
	const dps: bigint[][] = Array.from({length: n}, x => Array(10).fill(0n));
	let x_cur = queue.pop();
	if(typeof x_cur === "undefined") {
		return;
	}
	dps[0][Number(x_cur)] = 1n;
	let j = 1;
	while (!queue.isEmpty()) {
		x_cur = queue.pop();
		for(let i = 0n; i < 10n; i++) {
			if(typeof x_cur !== "undefined") {
				// console.log(x_cur + i, x_cur * i, dps[j - 1][i]);
				dps[j][Number((x_cur + i) % 10n)] = (dps[j][Number((x_cur + i) % 10n)] + dps[j - 1][Number(	i)]) % mod;
				dps[j][Number((x_cur * i) % 10n)] = (dps[j][Number((x_cur * i) % 10n)] + dps[j - 1][Number(	i)]) % mod;
			}
		}
		j++;
	}

	console.log(dps[n - 1].join("\n"))




}

mainTessokuAbc220d();
