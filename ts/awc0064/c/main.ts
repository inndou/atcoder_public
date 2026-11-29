
const mainAwc0064c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const dps: Record<number, number>[] = Array.from({length: n + 1}, (): Record<number, number> => { return  {}});
	dps[0][0] = 0;
	for(let i = 1; i <= n; i++) {
		const [r, t] = stdins[i].trim().split(" ").map(Number);
		for(const key in dps[i - 1]) {
			const j = Number(key)
			if (j + t <= m) {
				if (dps[i][j + t] >= 0) {
					dps[i][j + t] = Math.max(dps[i][j + t], dps[i - 1][j] + r);
				} else {
					dps[i][j + t] = dps[i - 1][j] + r;
				}
			}
			if(dps[i][j] >= 0) {
				dps[i][j] = Math.max(dps[i][j], dps[i - 1][j]);
			} else {
				dps[i][j] = dps[i - 1][j];
			}
		}
	}

	console.log(Object.values(dps[n]).reduce((x, y) => Math.max(x, y)));
}

mainAwc0064c();
