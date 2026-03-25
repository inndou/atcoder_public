
const mainTessokuB16 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const hs = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const dps = Array(n).fill(Number.MAX_SAFE_INTEGER);
	dps[0] = 0;
	for(let i = 1; i < n; i++) {
		dps[i] = Math.min(dps[i], dps[i - 1] + Math.abs(hs[i] - hs[i - 1]));
		if(i >= 2) {
			dps[i] = Math.min(dps[i], dps[i - 2] + Math.abs(hs[i] - hs[i - 2]));
		}
	}
	console.log(dps[n - 1]);
}

mainTessokuB16();






