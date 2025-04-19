
const mainAbc214c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const ss = stdins[1].trim().split(" ").map(BigInt);
	const ts = stdins[2].trim().split(" ").map(BigInt);

	const dps:BigInt[] = Array(n).fill(Number.MAX_SAFE_INTEGER);
	debugger;
	for(let i = 0; i < n; i++) {
		if(i > 0) {
			// dps[i] = Math.min(dps[i], dps[i - 1] + ss[i - 1]);
			if(dps[i] > dps[i - 1] + ss[i - 1]) {
				dps[i] = dps[i - 1] + ss[i - 1];
			}
		}
		// dps[i] = Math.min(dps[i], ts[i]);
		if(dps[i] > ts[i]) {
			dps[i] = ts[i];
		}
		console.log(dps[i].toString())
	}
}

mainAbc214c();
