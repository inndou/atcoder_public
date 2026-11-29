
const mainAwc0054c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const ss = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const imos = Array(n + 1).fill(0);
	for(let i = 0; i < m; i++) {
		let [l, r, w] = stdins[2 + i].trim().split(" ").map(Number);
		l--; r--;
		imos[l] += w;
		imos[r + 1] -= w;
	}
	// console.log(imos)

	const cums = Array(n + 1).fill(0)
	for(let i = 1; i <= n; i++) {
		cums[i] = cums[i - 1] + imos[i - 1];
	}
	// console.log(cums)
	let ans = 0;
	for(let i = 1; i <= n; i++) {
		if(cums[i] > ss[i - 1]) {
			ans++
		}
	}

	console.log(ans);
}

mainAwc0054c();
