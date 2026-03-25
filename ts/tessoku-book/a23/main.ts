
const decToBin = (n: number): string => {
	let str = '';
	while (n > 0) {
		str = (n % 2).toString() + str;
		n = Math.floor(n / 2);
	}
	return str;
}

const binToDec = (str: string): number => {
	let num = 0;
	for (let i = 0; i < str.length; i++) {
		num = num * 2 + Number(str[i]);
	}

	return num;
}

const mainTessokuA23 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [n, m] = stdins[0].split(" ").map(Number);

	const as = Array.from({length: n}, () => []);
	for (let i = 0; i < m; i++) {
		as[i] = stdins[i + 1].split(" ").map(Number);
	}

	const dps = Array.from({length: m + 1}, () => Array(1 << n).fill(Number.MAX_SAFE_INTEGER));
	dps[0][0] = 0
	for (let i = 1; i <= m; i++) {
		const aValues = as[i - 1];
		const aNum = binToDec(aValues.join(""))
		for (let j = 0; j < (1 << n); j++) {
			if (dps[i - 1][j] === Number.MAX_SAFE_INTEGER) {
				continue;
			}


			// 追加あり
			if ((j | aNum) < (1 << n)) {
				// console.log(j)
				// console.log(aNum)
				// console.log(j | aNum)
				dps[i][j | aNum] = Math.min(dps[i][j | aNum], dps[i - 1][j] + 1);
			}

			// 追加なし
			dps[i][j] = Math.min(dps[i][j], dps[i - 1][j]);
		}
	}

	// console.log(dps)
	if (dps[m][(1 << n) - 1] === Number.MAX_SAFE_INTEGER) {
		console.log("-1");
	} else {
		console.log(dps[m][(1 << n) - 1].toString())
	}


// //	const as = stdins[0].split(" ");
// 	let as = [];
// 	for(let i = 0; i < m; i++) {
// 		as.push(stdins[i + 1].split(" ").map(Number));
// 	}
//
// 	const dps = Array.from({length: m + 1}, () => Array((1 << n)).fill(Number.MAX_SAFE_INTEGER));
// 	dps[0][0] = 0;
// 	for(let i = 1; i <= m; i++) {
// 		const additional_bit = parseInt(as[i - 1].join(""), 2);
// 		for(let j = 0; j < (1 << n); j++) { // 元
// 			if(dps[i - 1][j] === Number.MAX_SAFE_INTEGER) {
// 				continue;
// 			}
// 			// 追加あり
// 			dps[i][j | additional_bit] = Math.min(dps[i][j | additional_bit], dps[i - 1][j] + 1);
//
// 			// 追加なし
// 			dps[i][j] = Math.min(dps[i][j], dps[i - 1][j]);
// 		}
// 	}
//
// 	// console.log(dps)
// 	if(dps[m][((1 << n) - 1)] === Number.MAX_SAFE_INTEGER) {
// 		console.log(-1)
// 	} else {
// 		console.log(dps[m][((1 << n) - 1)])
// 	}
}

mainTessokuA23();
