
const mainAwc0039b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	// const q = Number(stdins[0].trim());
	const [n, m, t] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const scores: number[][] = Array.from({length: n}, () => [
		0,0
	]);
	console.log(scores)
	for(let i = 0; i < m; i++) {
		const [c, s] = stdins[i + 1].trim().split(" ").map(Number);
		scores[c][0]++;
		scores[c][1] += s;
	}

	let ans = 0;
	for(let i = 0; i < n; i++) {
		const [a, b] = scores[i];
		if(b < a * t) {
			ans++;
		}
	}
	console.log(ans)
}

mainAwc0039b();
