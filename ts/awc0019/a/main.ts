
const mainAwc0019a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(BigInt);
	const ss = stdins[1].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = 0;
	for(let i = 0; i < n; i++) {
		const s = ss[i];
		if(s >= k) {
			ans++;
		}
	}
	console.log(ans)
}

mainAwc0019a();



