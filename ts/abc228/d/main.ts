
const mainAbc228d = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const q = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const n = 1048576;

	const dists = new Set<number>();
	const map = new Map<number, bigint>();
	for(let i = 0; i < n; i++) {
		set.add(i);
		map.set(i, -1n);
	}

	for(let i = 0; i < q; i++ ){
		const [t, s] = stdins[i + 1].trim().split(" ").map(BigInt);

		// if(t === 1n) {
		// 	set.delete(Number(s))
		// } else {
		// 	console.log(map.get(n))
		// }
	}

}

mainAbc228d();
