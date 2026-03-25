
const mainAwc0028a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const ps: number[] = stdins[1].trim().split(" ").map(Number);

	let ans = 0;
	for(let i = 0; i < n; i ++) {
		if (ps[i] >= k) {
			ans += ps[i]
		}
	}
	console.log(ans)
}

mainAwc0028a();



