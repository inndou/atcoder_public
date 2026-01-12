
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

	const dps = Array(n).fill(-1)
	dps[0] = 0;
	for (let i = 0; i < n - 1; i ++) {
		const a  = as[i] - 1;
		const b  = bs[i] - 1;
		if(dps[i] === -1) continue;
		dps[a] = Math.max(dps[a], dps[i] + 100)
		dps[b] = Math.max(dps[b], dps[i] + 150)
	}

	console.log(dps[n - 1])
}

mainTessokuA22();
