
const mainAws0021b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const ps = stdins[1].trim().split(" ").map(Number);

	for(let i = 0; i < n; i++) {
		const kcs = stdins[i + 2].trim().split(" ").map(Number);
		const k = kcs[0];
		const cs = kcs.slice(1);
		cs.sort()
		let pMax = -1
		let ans = 0
		for(let j = 0; j < k; j++) {
			const c = cs[j] - 1;
			const p = ps[c];
			if(p > pMax) {
				pMax = p;
				ans = c + 1
			}
		}
		console.log(ans)
	}
}

mainAws0021b();
