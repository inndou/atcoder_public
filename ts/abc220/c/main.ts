
const mainTessokuA220c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(BigInt);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const x = BigInt(stdins[2].trim());

	const sum = as.reduce((x: bigint, y: bigint) => x + y );
	// const rest = x % sum;
	const rest_mul: bigint 	= BigInt((x / sum).toString());
	let limit = rest_mul * sum
	let i: number;
	for(i = 0; i < as.length; i++) {
		limit += as[i];
		if(limit > x) break;
	}

	console.log((rest_mul * BigInt(as.length) + BigInt(i) + 1n).toString());

}

mainTessokuA220c();
