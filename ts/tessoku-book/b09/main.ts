
const mainTessokuB09 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const h = 1501; // TODO
	const w = 1501;

	const grids = Array.from({length: h + 1}, () => Array(w + 1).fill(0))

	for(let i = 0; i < n; i++) {
		const [a, b, c, d] = stdins[i + 1].trim().split(" ").map(Number);
		// console.log(a, b, c, d)
		for(let j = a; j < c; j++) {
			grids[j][b]++;
			grids[j][d]--;
		}
		//
		// grids[a][b]++;
		// grids[c][d]--;
	}
	// console.log(grids)

	const cums = Array.from({length: h + 1}, () => Array(w + 1).fill(0))
	let ans = 0;
	for(let i = 0; i < h + 1; i++) {
		let value = 0;
		for (let j = 0; j < w + 1; j++) {
			value += grids[i][j];
			if(value >= 1) {
				ans++;
			}
			// console.log(value)
		}
	}
	console.log(ans)

	// let ans = 0;
	// for(let i = 0; i < h + 1; i++) {
	// 	for (let j = 0; j < w + 1; j++) {
	// 		if(cums[i][j] >= 1) {
	// 			ans++;
	// 		}
	// 	}
	// }
	// console.log(ans)


	//
	// const cums = Array.from({length: h + 1}, () => Array(w + 1).fill(0))
	// for(let i = 1; i < h + 1; i++) {
	// 	for (let j = 1; j < w + 1; j++) {
	// 		// console.log(grids[i - 1][j - 1])
	// 		cums[i][j] = cums[i][j - 1] + cums[i - 1][j] - cums[i - 1][j - 1] + grids[i][j];
	// 	}
	// }

	// console.log(cums)
}

mainTessokuB09();
