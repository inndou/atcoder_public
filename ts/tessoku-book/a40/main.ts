
const mainTessokuA40 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0]);
//	const [n, m] = stdins[0].split(" ").map(Number);
	const as = stdins[1].split(" ").map(Number);
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}

	const dists: Record<string, bigint> = {}
	for(let a of as) {
		dists[a] ??= 0n;
		dists[a]++;
	}

	let ans = 0n;
	for(let value of Object.values(dists)) {
		if(value >= 3) {
			ans += combination(value, 3n);
		}
	}

	console.log(ans.toString());
}

function combination(n: bigint, r: bigint): bigint {
	let numerator = factorial(n);
	let denominator = factorial(n - r) * factorial(r)
	return BigInt(numerator / denominator);
}

function factorial(n: bigint): bigint {
	if(n === 0n) {
		return 1n
	}
	return n * factorial(n - 1n)
}

mainTessokuA40();
