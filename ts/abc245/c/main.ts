
const mainAbc245c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, k] = stdins[0].trim().split(" ").map((x: string) => parseInt(x));
	const as = stdins[1].trim().split(" ").map((x: string) => parseInt(x));
	const bs = stdins[2].trim().split(" ").map((x: string) => parseInt(x));


	const dps = Array.from({length: n}, () => [-1, -1]);
	dps[0] = [as[0], bs[0]];
	for(let i = 1; i <= n; i++) {
		const aPre = dps[i - 1][0];
		const bPre = dps[i - 1][1];
		const aCur = as[i];
		const bCur = bs[i];

		if(aPre !== -1 && Math.abs(aPre - aCur) <= k) {
			dps[i][0] = aCur
		}
		if(aPre !== -1 && Math.abs(aPre - bCur) <= k) {
			dps[i][1] = bCur
		}
		if(bPre !== -1 && Math.abs(bPre - aCur) <= k) {
			dps[i][0] = aCur
		}
		if(bPre !== -1 && Math.abs(bPre - bCur) <= k) {
			dps[i][1] = bCur
		}
	}


	if(dps[n - 1][0] !== -1 || dps[n - 1][1] !== -1) {
		console.log("Yes");
		return;
	}
	console.log("No");


	// const dps = Array.from({length: n}, () => Array(2).fill(false))
	// dps[0][0] = true
	// dps[0][1] = true
	// for(let i = 1; i < n; i++ ){
	// 	for(let j = 0; j < 2; j++) {
	// 		let value;
	// 		if(j == 0) {
	// 			value = as[i];
	// 		} else {
	// 			value = bs[i];
	// 		}
	// 		if (dps[i - 1][0] === true && Math.abs(as[i - 1] - value) <= k) {
	// 			dps[i][j] = true
	// 		} else if(dps[i - 1][1] === true && Math.abs(bs[i - 1] - value) <= k) {
	// 			dps[i][j] = true
	// 		}
	// 	}
	// }
	//
	// for(const dp of dps[n - 1]) {
	// 	if (dp === true) {
	// 		console.log('Yes')
	// 		return;
	// 	}
	// }
	// console.log('No')
}

mainAbc245c();
