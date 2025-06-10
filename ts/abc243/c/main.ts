
const mainAbc243c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const xys = [];
	for(let i = 0; i < n; i++) {
		const [x, y] = stdins[i + 1].trim().split(" ").map(Number);
		xys.push([x, y]);
	}
	const ss = stdins[n + 1].trim().split("");

	const yxs: Record<number, {pos: number, dir: string}[]> = {};
	for(let i = 0; i < n; i++) {
		const [x, y] = xys[i];
		yxs[y] ??= [];
		yxs[y].push({
			pos: x,
			dir: ss[i]
		});
	}
	for(let i = 0; i < Object.keys(yxs).length; i++) { // 並び替え
		const key = Number(Object.keys(yxs)[i]);
		yxs[key].sort((x, y): number => {
			return x.pos - y.pos;
		});
	}
	for(let i = 0; i < Object.keys(yxs).length; i++) { // 並び替え
		const key = Number(Object.keys(yxs)[i]);
		let hasRight = false;
		for(const xPoss of yxs[key]) {
			const pos = xPoss.pos;
			const dir = xPoss.dir;
			if(dir === "R") {
				hasRight = true;
			}
			if(hasRight) {
				if(dir === "L") {
					console.log("Yes")
					return;
				}
			}
		}

	}
	console.log("No")
}

mainAbc243c()










