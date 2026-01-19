
const mainTessokuB40 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const dists: Record<number, number> = {};
	as.forEach(a => {
		dists[a % 100] = (dists[a % 100] ?? 0) + 1
	})
	// console.log(dists)

	let ans = 0;
	for(const [aString ,cnt] of Object.entries(dists)) {
		const a = Number(aString);
		if(a === 0 || a === 50) {
			// console.log(a)
			// console.log(dists[a] * (dists[a] - 1) / 2)
			ans += dists[a] * (dists[a] - 1) / 2;
		} else if(a < 50) {
			if (typeof dists[100 - a] !== "undefined") {
				// console.log(a)
				ans += dists[a] * dists[100 - a];
			}
		}
	}
	console.log(ans)



}

mainTessokuB40();
