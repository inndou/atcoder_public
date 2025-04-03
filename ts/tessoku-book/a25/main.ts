
const mainTessokuA25 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [h, w] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
	let cs = [];
	for(let i = 0; i < h; i++) {
		cs.push(stdins[i + 1].split(""));
	}

	const dps = Array.from({length: h}, () => Array(w).fill(0));
	// dps[0][0] = 1;
	for(let i = 0; i < h; i++) {
		for (let j = 0; j < w; j++) {
			if(cs[i][j] === "#") {
				dps[i][j] = 0;
				continue;
			}

			if(i === 0 && j === 0) {
				dps[i][j] = 1;
			} else if(i === 0) {
				dps[i][j] = dps[i][j - 1];
			} else if(j === 0) {
				dps[i][j] = dps[i - 1][j];
			} else {
				dps[i][j] = dps[i - 1][j] + dps[i][j - 1];
			}
		}
	}

	console.log(dps[h - 1][w - 1]);
}

mainTessokuA25();
