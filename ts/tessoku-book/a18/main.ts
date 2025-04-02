
const mainTessokuA18 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [n, s] = stdins[0].split(" ").map(Number);
	const as = stdins[1].split(" ").map(Number);
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}


	const dists = Array.from({length: n + 1}, () => Array(10000 * n + 1).fill(false));
	dists[0][0] = true;
	for(let i = 1; i <= n; i++) {
		for(let j = 0; j < 10000 * n; j++) {
			if(dists[i - 1][j] === true) {
				// 追加あり
				dists[i][j + as[i - 1]] = true;
				// 追加なし
				dists[i][j] = true;
			}
		}
	}

	if(dists[n][s] === true) {
		console.log("Yes")
	} else {
		console.log("No")
	}
}

mainTessokuA18();
