
const main = () => {
	const n = require("fs").readFileSync("/dev/stdin", "utf8");
	// const n = 1000000000000000000

	let ans = 0;
	for (let i: bigint = 0n; i < 100; i++) {
		if(2n ** i > BigInt(n)) {
			console.log(Number(i - 1n));
			return;
		}
	}
}

main();

Number.MAX_SAFE_INTEGER