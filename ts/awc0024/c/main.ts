
const mainAwc0024c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [h, w] = stdins[0].trim().split(" ").map(Number);

	const grids = [];
	for(let i = 0; i < h; i++) {
		grids.push(stdins[i + 1].trim().split(""))
	}
	const verticals: Record<string, number>[] = Array.from({length: h}, () => ({}))
	for(let i = 0; i < h; i++) {
		for(let j = 0; j < w; j++) {
			const char = grids[i][j];
			verticals[i][char] ??= 0
			verticals[i][char]++
		}
	}
	const horizontals: Record<string, number>[] = Array.from({length: w}, () => ({}))
	for(let i = 0; i < h; i++) {
		for(let j = 0; j < w; j++) {
			const char = grids[i][j];
			horizontals[j][char] ??= 0
			horizontals[j][char]++
		}
	}
	// console.log(verticals)
	// console.log(horizontals)

	let ans = ''
	for(let i = 0; i < h; i++) {
		for (let j = 0; j < w; j++) {
			const char = grids[i][j]
			if(verticals[i][char] === 1 && horizontals[j][char] === 1) {
				ans += char
			}
		}
	}

	console.log(ans)
}

mainAwc0024c();
