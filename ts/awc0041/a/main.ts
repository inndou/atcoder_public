
const mainAwc0041a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const cks: number[][] = Array.from({length: n}, () => [0, 0])
	for(let i = 0; i < n; i ++) {
		const [c, k] = stdins[i + 1].trim().split(" ").map(Number);
		cks[i] = [c, k]
	}
	let ans = 0;
	for(let i = 0; i < m; i ++) {
		let p = Number(stdins[n + i + 1].trim());
		p--;
		// console.log(p)
		if(cks[p][1] === 0) {
			continue;
		}
		cks[p][1] --;
		ans += cks[p][0];
	}
	console.log(ans);
}

mainAwc0041a();
