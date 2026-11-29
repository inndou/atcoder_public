
const mainAwc0074a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	for(let i = 0; i < n; i++) {
		const tmp: bigint[] = stdins[i + 1].trim().split(" ").map(BigInt);
		const [l, t] = tmp

		let ans  = l / t;
		if (l % t !== 0n && l % t >= t / 2n) ans++;
		console.log(ans.toString())
	}

}

mainAwc0074a();
