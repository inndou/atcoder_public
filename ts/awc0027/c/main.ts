
const mainAwc0027c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n] = stdins[0].trim().split(" ").map(BigInt);
	const xs: number[] = stdins[1].trim().split(" ").map(Number);
	xs.sort((x, y) => x - y)
	let ans = Number.MIN_SAFE_INTEGER
	for(let i = 1; i < n; i++) {
		ans = Math.max(ans, xs[i] - xs[i - 1])
	}
	if(ans === Number.MIN_SAFE_INTEGER) {
		console.log(0)
	} else {
		console.log(ans)
	}
}

mainAwc0027c();
