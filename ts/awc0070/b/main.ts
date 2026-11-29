
const mainAwc0070b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let sum  = 0;
	let ans = 0;
	for(let i = 0; i < n; i++) {
		sum += as[i];
		if((i + 1) * as[i] >= sum) {
			ans += 1
		}
	}
	console.log(ans)

}

mainAwc0070b();
