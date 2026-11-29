
const mainAwc0043a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(BigInt);
	const as = stdins[1].trim().split(" ").map(BigInt);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	let ans: bigint = m;
	for (let i = 0n; i < n; i ++) {
		const a: bigint = as[Number(i)];
		ans = ans * a / 100n
		// console.log(ans)
	}
	console.log(ans.toString())

}

mainAwc0043a();
