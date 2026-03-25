
const mainAwc0021a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(BigInt);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = 0;
	for(let i = 0; i < n; i++) {
		const abs = stdins[1 + i].trim().split(" ");
		const a = abs[0];
		for(let j = 0; j < a; j++) {
			const b = abs[j + 1];
			if (b >= k) ans++;
		}
	}
	console.log(ans)
}

mainAwc0021a();



