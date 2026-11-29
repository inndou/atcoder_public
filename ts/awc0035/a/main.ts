
const mainAwc0035a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const ps = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	for(let i = 0; i < m; i++) {
		const [u, v, w] = stdins[2 + i].trim().split(" ").map(Number);
		ps[u - 1] -= w
		ps[v - 1] += w
	}

	let max = -1;
	let index = -1;
	// console.log(ps)
	for(let i = 0; i < n; i++) {
		const p = ps[i];
		if(p > max) {
			index = i;
			max = p;
		}
	}
	console.log(index + 1)
}

mainAwc0035a();
