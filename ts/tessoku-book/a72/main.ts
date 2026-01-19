
const mainTessokuA72 = () => {
	const stdin: string = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins: string[] = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [h, w, k] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
// 	const graphs = Array.from({length: h}, () => Array(w).fill('.'));
	const graphs: number[][] = stdins.slice(1, h + 1).map((stdin: string) => {
		const lines = stdin.trim()
		const lineNums = [];
		for(let i = 0; i < w; i++) {
			if(lines[i] === "#") {
				lineNums[i] = 0;
			} else {
				lineNums[i] = 1;
			}
		}
		return lineNums;
		// return [...stdin.trim()];
	});

	// const graphVerticals:number[][] = [];
	// for(let i = 0; i < h; i++) {
	// 	for(let j = 0; j < w; j++) {
	// 		graphVerticals[j][i] = graphs[i][j];
	// 	}
	// }

	let ans = Number.MIN_SAFE_INTEGER;
	for(let i = 0; i < (1 << h); i++) {
		let sum = i.toString(2).split("").filter(x => x === "1").length * w;
		const k_rest = k - i.toString(2).split("").filter(x => x === "1").length;
		// console.log(i)
		// console.log(k_rest)
		if(k_rest < 0) { // 行数不足
			continue;
		} else if(k_rest === 0) {
			ans = Math.max(ans, sum);
		}

		const counts: number[] = Array(w).fill(0);
		for(let j = 0; j < h; j++) {
			if(((i >> j) & 1) !== 1 ){
				for(let k = 0; k < w; k++) {
					counts[k] += graphs[j][k];
					if(graphs[j][k] === 0){
						sum++;
					}
				}
			}
		}
		// console.log(sum, k_rest)
		if(k_rest > 0) {
			counts.sort((x, y) => y - x)
			sum += counts.slice(0, k_rest).reduce((x, y) => x + y)
		}
		// console.log(sum)
		ans = Math.max(ans, sum);
	}
	console.log(ans)
}

mainTessokuA72();

// TODO if(((i >> j) & 1) !== 1 ){ に===1の場合のカウントも含めるとちょっとシンプル




















