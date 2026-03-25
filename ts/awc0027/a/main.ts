
const mainAwc0027a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, s, t] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);

	let ans = 0;
	for(let i = 0; i < n; i ++) {
		if (Math.abs(as[i] - s) <= t) {
			ans++
		}
	}
	console.log(ans)
}

mainAwc0027a();



