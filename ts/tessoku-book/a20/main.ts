
const mainTessokuA20 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const s: string = stdins[0];
	const t: string = stdins[1];

	const maps: number[][] = Array.from({length: s.length + 1}, () => Array(t.length + 1).fill(0))
	// console.log(maps)
	for(let i = 1; i <= s.length; i++) {
		for(let j = 1; j <= t.length; j++) {
			// 文字列が一致
			if(s[i - 1] === t[j - 1]) {
				maps[i][j] = Math.max(maps[i][j - 1], maps[i - 1][j], maps[i - 1][j - 1] + 1);
			} else {
				maps[i][j] = Math.max(maps[i][j - 1], maps[i - 1][j]);
			}
		}
	}

	// console.log(maps);
	console.log(maps[s.length][t.length]);
}

mainTessokuA20();
