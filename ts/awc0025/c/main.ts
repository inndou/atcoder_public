
const mainAwc0025c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const ds: number[] = stdins[1].trim().split(" ").map(Number);
	ds.sort((x, y) => y - x)
	if(ds.length <= m) {
		console.log(0)
	} else {
		const ans = ds.slice(m).reduce((x, y) => Math.max(x, y));
		console.log(ans)
	}
}

mainAwc0025c();
