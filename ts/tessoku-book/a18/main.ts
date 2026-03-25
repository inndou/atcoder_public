
const mainTessokuA18 = () => {
	// const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	// const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
// 	const [n, s] = stdins[0].split(" ").map(Number);
// 	const as = stdins[1].split(" ").map(Number);
	const input = require("fs").readFileSync("/dev/stdin", "utf8").split(/\s+/);
    if (input[0] === "") input.shift(); // 冒頭に空文字がある場合の対策

    let ptr = 0;
    const n = parseInt(input[ptr++]);
    const s = parseInt(input[ptr++]);
    const as = [];
    for (let i = 0; i < n; i++) {
        as.push(parseInt(input[ptr++]));
    }
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}

	const dps: boolean[][] = Array.from({length: n + 1}, () => Array(s + 1).fill(false));
	dps[0][0] = true

	for(let i = 1; i < n + 1; i++) {
		for(let j = 0; j < s + 1; j++) {
			const a = as[i - 1];
			if(!dps[i - 1][j]) continue;
			// 追加あり
			if(j + a <= s) {
				dps[i][j + a] = true;
			}
			// 追加なし
			dps[i][j] = true;
		}
	}

	// console.log(dps)

	if(dps[n][s]) {
		console.log("Yes");
	} else {
		console.log("No");
	}
}

mainTessokuA18();
