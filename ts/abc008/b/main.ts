
const mainAbc008b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const [n, ...ss]  = stdin.split("\n");
	
	const dists: Record<string, number> = {};
	ss.forEach((s: string) => {
		dists[s] ??= 0;
		dists[s]++;
	})

	const sorted = Object.entries(dists).sort((x, y) => {
		return y[1] - x[1]
	});
	console.log(sorted[0][0]);
}

mainAbc008b();
