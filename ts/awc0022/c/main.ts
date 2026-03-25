
const mainAwc0022c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, m, k, t] = stdins[0].trim().split(" ").map(Number);
	const bs = stdins[1].trim().split(" ").map(Number);

	const cums = Array(n + 1).fill(0);
	const bSet  = new Set()
	for(let i = 0; i < m; i++) {
		bSet.add(bs[i] - 1)
	}
	// console.log(bSet)
	for(let i = 1; i <= n; i++) {
		const value = bSet.has(i - 1) ? 1: 0
		cums[i] = cums[i - 1] + value;
	}

	// console.log(cums)
	for(let i = 0; i < k; i++) {
		const [l, r] = stdins[2 + i].trim().split(" ").map(Number);
		if(cums[r] - cums[l - 1] >= t) {
			console.log("YES");
		} else {
			console.log("NO");
		}
	}
}

mainAwc0022c();
