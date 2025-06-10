
function min(x: bigint, y: bigint): bigint {
	if(x > y) {
		return y;
	}
	return x;
}
function max(x: bigint, y: bigint): bigint {
	if(x > y) {
		return y;
	}
	return x;
}

const mainAbc230c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, a, b]:bigint[] = stdins[0].trim().split(" ").map(BigInt);
	const [p, q, r, s]:bigint[] = stdins[1].trim().split(" ").map(BigInt);

	for(let i: bigint = p; i <= q; i++) {
		for(let j: bigint = r; j <= s; j++) {
			// i = a + k, j = b + k
			// i - a = k, j - b = k
			if(
				(i - a === j - b)
				&& max(1n, 1n - b + a) <= i
				&& i <= min(n, n - b + a)
			) {
				// success
				// console.log("#");
				process.stdout.write("#")
				continue;
			}

			// i = a + k, j = b + k
			// i - a = k, j - b = k
			if(
				(i - a === b - j)
				&& max(1n, b - n + a) <= i
				&& i <= min(n, b - 1n + a)
			) {
				// success
				// console.log("#");
				process.stdout.write("#")
				continue;
			}
			// console.log(".");
			process.stdout.write(".")
		}
		console.log()
	}
}

mainAbc230c();
