
const mainAwc0017a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = 0;
	for(let i = 0; i < n; i++) {
		const [c, d] = stdins[1 + i].trim().split(" ").map(Number);
		if(c <= k) {
			ans += d;
		}
	}
	console.log(ans)
}

mainAwc0017a();



