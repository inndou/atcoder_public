
const mainAwc0058a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, p, t, c] = stdins[0].trim().split(" ").map(Number);
	const ss: number[] = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	if (ss.length === 0) {
		if (p >= t) {
			console.log(0)
		} else {
			console.log(-1)
		}
	} else {
		let max = ss.reduce((x, y) => Math.max(x, y));
		if (p >= t) {
			console.log(0)
		} else {
			if (t <= max) {
				console.log(c)
			} else {
				console.log(-1)
			}
		}
	}
}

mainAwc0058a();
