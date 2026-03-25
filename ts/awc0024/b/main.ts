
const mainAws0024b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m, k] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const isKnows = Array(n).fill(false)
	for(let i = 0; i < k; i++) {
		isKnows[i] = true;
	}
	for(let i = 0; i < m; i++) {
		const [a, b] = stdins[1 + i].trim().split(" ").map(Number);
		if(isKnows[a - 1] || isKnows[b - 1]) {
			isKnows[a - 1] = true
			isKnows[b - 1] = true
		}
	}
	const anss = isKnows.filter(x => x)
	console.log(anss.length)
}

mainAws0024b();
