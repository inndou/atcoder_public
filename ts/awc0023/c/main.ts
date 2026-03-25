
const mainAwc0021c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, k] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const values = Array(n).fill(-1);
	for(let i = 0; i < n; i++) {
		const cmps: number[] = stdins[1 + i].trim().split(" ").map(Number);
		const c = cmps[0];
		const m = cmps[1];
		const ps = cmps.slice(2);

		values[i] = - c + ps.reduce((x, y) => x + y);
	}
	values.sort((x, y) => y - x);
	let ans = 0;
	for(let i = 0; i < Math.min(k, values.length); i++) {
		const value = values[i];
		if (value <= 0) {
			break
		}

		ans += value;
	}
	// console.log(values)
	console.log(ans)
}

mainAwc0021c();
