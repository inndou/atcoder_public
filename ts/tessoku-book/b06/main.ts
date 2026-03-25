
const mainTessokuB06 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);

	const cumOks = Array(n + 1).fill(0);
	const cumNgs = Array(n + 1).fill(0);
	for(let i = 1; i < n + 1; i++) {
		cumOks[i] = cumOks[i - 1] + (as[i - 1] === 1 ? 1 : 0)
		cumNgs[i] = cumNgs[i - 1] + (as[i - 1] === 0 ? 1 : 0)
	}

	const q = Number(stdins[2].trim());
	for(let i = 0; i < q; i++) {
		const [l, r] = stdins[3 + i].trim().split(" ").map(Number);
		const okCnt = cumOks[r] - cumOks[l - 1]
		const ngCnt = cumNgs[r] - cumNgs[l - 1]
		if(okCnt > ngCnt) {
			console.log("win")
		} else if(okCnt < ngCnt) {
			console.log("lose")
		} else {
			console.log("draw")
		}
	}



	// const cums: number[] = [...Array(n + 1)].fill(0);
	// for(let i = 1; i < n + 1; i++ ) {
	// 	cums[i] = cums[i - 1] + as[i - 1];
	// }
	//
	// // console.log(cums);
	// const q = Number(stdins[2].trim());
	// for(let i = 0; i < q ; i++) {
	// 	const [l, r] = stdins[3 + i].trim().split(" ").map(Number);
	// 	const winCnt = cums[r] - cums[l - 1];
	// 	const loseCnt = r - l + 1 - winCnt;
	// 	if(winCnt === loseCnt) {
	// 		console.log("draw");
	// 	} else if(winCnt > loseCnt) {
	// 		console.log("win");
	// 	} else {
	// 		console.log("lose");
	// 	}
	// }

//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

}

mainTessokuB06();
