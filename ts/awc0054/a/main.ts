
const mainAwc0054a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const dists: Record<string, number> = {}
	for(let i = 0; i < n; i++) {
		const s = stdins[i + 1].trim();
		dists[s[0]] ??= 0;
		dists[s[0]] += 1;
	}

	let ans = 0;
	for(const [key, value] of Object.entries(dists)) {
		ans = Math.max(value, ans);
	}
	console.log(ans)
}

mainAwc0054a();
