
const mainAbc005b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8");

	const [n, ...ts] = stdin.trim().split("\n").map((x: string) => parseInt(x.trim()))

	const ans = ts.reduce((x: number, y: number) => Math.min(x, y))
	console.log(ans)
}

mainAbc005b();
