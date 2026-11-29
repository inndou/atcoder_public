
const mainAwc0034a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const cs = stdins[1].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const dists: number[] = Array(n).fill(0)
	for (let i = 0; i < m;i ++) {
		const [t] = stdins[2 + i].trim().split(" ").map(Number);
		if (dists[t - 1] < cs[t - 1])
		dists[t - 1]++
	}
	console.log(dists.reduce((x, y) => x + y))
}

mainAwc0034a();
