
const mainAwc00o65a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	// const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = 0;
	for(let i = 0; i < n; i++) {
		if(i !== 0 && i % k === 0) {
			ans += 1;
		}
		const a = as[i];
		ans += a;
	}
	console.log(ans)
}

mainAwc00o65a();








