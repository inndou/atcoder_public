
const mainAws0025b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [h, w, n] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const grids: string[][] = [];
	for(let i = 0; i < h; i++) {
		grids.push(stdins[i + 1].trim().split(""))
	}
	const ts: string[] = stdins[h + 1].trim().split("")
	// console.log(ts)
	let y = 0
	let x = 0
	grids[0][0] = '.'
	ts.forEach((t) => {
		// console.log(y, x)
		if(t === 'U') {
			y--;
			if(y < 0) y++;
		} else if(t === 'D') {
			y++;
			if(y >= h) y--;
		} else if(t === 'L') {
			x--;
			if(x < 0) x++;
		} else if(t === 'R') {
			x++;
			if(x >= w) x--;
		}
		grids[y][x] = '.';
	});

	let ans = 0;
	for(let i = 0; i < h; i++) {
		for(let j = 0; j < w; j++) {
			if(grids[i][j] === '#') {
				ans++;
			}
		}
	}
	console.log(ans)
}

mainAws0025b();
