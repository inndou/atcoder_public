
function combinationTessokuA40(n: bigint, r: bigint): bigint {
	const numerator = factorialTessokuA40(n)
	const denominator = factorialTessokuA40(n - r) * factorialTessokuA40(r);
	return numerator / denominator
}

function factorialTessokuA40(n: bigint): bigint {
	let result = 1n;
	while (n > 1n) {
		result *= n;
		n -= 1n;
	}
	return result;
}


const mainTessokuA40 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0]);
	const as = stdins[1].split(" ").map(Number);

	const dists: Record<number, bigint> = {};
	for(let i = 0; i < n; i++ ) {
		const a = as[i];
		dists[a] = (dists[a] ?? 0n) + 1n
	}
	// console.log(dists)
	let ans: bigint = 0n;

	for(const [key, value] of Object.entries(dists)) {
		if(value >= 3) {
			ans += combinationTessokuA40(value, 3n);
		}
	}
	console.log(Number(ans));
}


mainTessokuA40();
