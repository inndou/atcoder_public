
function factorialTessokuA30(n: bigint, mod: bigint): bigint {
	let result = 1n;
	while(n > 1n) {
		result = result * n % mod
		n--;
	}
	return result;
}

function powModTessokuA30(base: bigint, exponent: bigint, mod: bigint):  bigint {
	const max = exponent.toString(2).length
	let result = 1n;
	for(let i = 0; i < max; i++) {
		if(((Number(exponent) >> i) & 1) === 1) {
			result = result * base % mod;
		}
		base = base * base % mod;
	}
	return result;
}


const mainTessokuA30 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, r]: bigint[] = stdins[0].split(" ").map(BigInt);
	const mod = 1000000007n;

	const numerator = factorialTessokuA30(n, mod)
	const denominator = factorialTessokuA30(n - r, mod) * factorialTessokuA30(r, mod);
	const ans = numerator * powModTessokuA30(denominator, mod - 2n, mod) % mod;
	console.log(Number(ans));
}
mainTessokuA30();


