
const mainAws0033b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, k, l, r] = stdins[0].trim().split(" ").map(Number);
	const ts: number[] = stdins[1].trim().split(" ").map(Number);
	const scores: number[] = Array(n).fill(0)
	for(let i = 0; i < n; i++) {
		const t = ts[i];
		if( t < l) {
			scores[i] = l - t;
		} else if(r < t) {
			scores[i] = t - r;
		}
	}
	scores.sort((x, y) => x - y);
	// console.log(scores)
	const anss = scores.slice(0, k)
	// console.log(anss)
	console.log(anss.reduce((x, y) => x + y))
}

mainAws0033b();
