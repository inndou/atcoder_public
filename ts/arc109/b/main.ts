
const mainArc109b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const n = BigInt(stdin);

	if(n === 1n) {
		console.log(1);
		return;
	} else if(n === 2n) {
		console.log(1);
		return;
	}

	function bigintSqrt(value: bigint) {
		if (value < 0n) throw new Error("value must be positive");
		if (value < 2n) return value;

		let x0 = value / 2n;
		let x1 = (x0 + value / x0) / 2n;

		while (x1 < x0) {
			x0 = x1;
			x1 = (x0 + value / x0) / 2n;
		}
		return x0;
	}
	let start
	if(n % 2n === 0n) {
		start = bigintSqrt(n / 2n)
	} else {
		start = bigintSqrt((n - 1n) / 2n)
	}


	let sub = 0n;
	for(let i = start; i < n; i++) {
		if( i * (i + 1n) > (n + 1n) * 2n) {
			break;
		}
		sub = i;
	}

	console.log(String(n - sub + 1n));
}

mainArc109b();
