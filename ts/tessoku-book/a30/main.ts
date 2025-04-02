
const mainTessokuA30 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, r] = stdins[0].split(" ").map(Number);
	const mod = 1000000007n;

	const numerator = factorial(BigInt(n), mod)
	const denominator = factorial(BigInt(r), mod) * factorial(BigInt(n - r), mod)
	const ans = numerator * power(denominator, mod - 2n, mod) % mod
	console.log(Number(ans))
}

function power(x: bigint, y: bigint, mod: bigint): bigint {
	let result: bigint = 1n;
	const i_max: bigint = 30n; // 数値が上がりすぎないようにある程度の数に収める
	for (let i: bigint = 0n; i < i_max; i++) {
		const two_to_i_power = 2n ** i;
		// if ((y / two_to_i_power) % 2 == 1) {
		if (y & two_to_i_power) {
			result = result * x % mod;
		}
		x = (x * x) % mod;
	}
	return result;
}

function factorial(x: bigint ,mod: bigint ): bigint  {
	let result = 1n;
	for(let i = 1n; i <= x; i++) {
		result = i * result % mod
	}
	return result;
}

mainTessokuA30();
