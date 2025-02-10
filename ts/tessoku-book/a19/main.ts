
const mainTessokuA19 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [n, w_max] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
	let wvs = [];
	for(let i = 1; i <= n; i++) {
		wvs.push(stdins[i].split(" ").map(Number));
	}

	const dps = Array.from({length: n + 1}, () => Array(w_max + 1).fill(Number.MIN_SAFE_INTEGER));
	dps[0][0] = 0;
	for(let i = 0; i < n; i++) {
		const [w, v] = wvs[i];
		for(let j = 0; j <= w_max; j++) {
			if(j + w <= w_max && dps[i][j] >= 0) {
				// 追加あり
				dps[i + 1][j + w] = Math.max(dps[i][j] + v, dps[i + 1][j + w]);
			}

			// 追加なし
			dps[i + 1][j] = Math.max(dps[i][j], dps[i + 1][j]);
		}
	}

	console.log(Math.max(dps[n].reduce((x, y) => Math.max(x, y))))
}

mainTessokuA19();
