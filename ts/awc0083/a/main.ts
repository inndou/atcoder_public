
const mainTessokuAwc0083a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, d] = stdins[0].trim().split(" ").map(BigInt);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let aSum = 0n;
	let bSum = 0n;
	for(let i = 0; i < n; i++) {
		const [a, b] = stdins[1 + i].trim().split(" ").map(BigInt);
		aSum += a;
		bSum += b;
	}

	console.log((aSum + bSum * d).toString())
}

mainTessokuAwc0083a();
