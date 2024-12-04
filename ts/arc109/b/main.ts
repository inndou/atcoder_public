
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

	let sub = 0n;
	for(let i = 0n; i < n; i++) {
		if( i * (i + 1n) > (n + 1n) * 2n) {
			break;
		}
		sub = i;
	}

	console.log(String(n - sub + 1n));
}

mainArc109b();
