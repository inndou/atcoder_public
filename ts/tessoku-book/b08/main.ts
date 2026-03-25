
const mainTessokuB08 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [h, w] = stdins[0].trim().split(" ").map(Number);
	// const xs = stdins[0].trim().split(" ");
	const xs = stdins.slice(1, h + 1).map((stdin: string) => {
		return stdin.trim().split(" ").map(Number);
	});
	// console.log(xs)
	const cums: bigint[][] = Array.from({length: h + 1}, () => Array(w + 1).fill(0))
	for(let i = 1; i < h + 1; i ++ ) {
		for(let j = 1; j < w + 1; j ++ ) {
			cums[i][j] = cums[i][j - 1] + cums[i - 1][j] - cums[i - 1][j - 1] + xs[i - 1][j - 1];
		}
	}

	// console.log(cums)

	const q = Number(stdins[h + 1].trim());
	for(let i = 0; i < q; i++) {
		const [a, b, c, d] = stdins[h + i + 2].trim().split(" ").map(Number);
		// console.log(a, b, c, d)
		const ans = cums[c][d] - cums[c][b - 1] - cums[a - 1][d] + cums[a - 1][b - 1];
		// const ans = cums[c + 1][d + 1] - cums[c + 1][b] - cums[a][d + 1] + cums[a][b];
		console.log(ans);
	}
}

mainTessokuB08();
