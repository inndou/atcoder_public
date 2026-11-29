
const mainAwc0058b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m, k] = stdins[0].trim().split(" ").map(Number);
	const hs = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	for(let i = 0; i < n; i++) {
		if(hs[i] < k) {
			hs[i] = 0;
		}
	}
	// console.log(hs)

	let sum = 0;
	let ans = 0;
	for(let i = 0; i < n; i++) {
		sum += hs[i]; // TODO
		if(i < m) {
			ans = Math.max(ans, sum)
			continue;
		}
		sum -= hs[i - m]
		// console.log(sum)
		ans = Math.max(ans, sum)
	}

	console.log(ans);
}

mainAwc0058b();
