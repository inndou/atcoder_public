
const mainTessokuA22 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0]);
//	const [n, m] = stdins[0].split(" ").map(Number);
	const as = stdins[1].split(" ").map(Number);
	const bs = stdins[2].split(" ").map(Number);
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}

	const dps: number[] = Array(n + 1).fill(Number.MIN_SAFE_INTEGER);
	dps[1] = 0;
	for(let i = 1; i < n; i++) {
		// A
		dps[as[i - 1]] = Math.max(dps[i] + 100, dps[as[i - 1]])

		// B
		dps[bs[i - 1]] = Math.max(dps[i] + 150, dps[bs[i - 1]])
	}

	console.log(dps[n])
}

mainTessokuA22();
