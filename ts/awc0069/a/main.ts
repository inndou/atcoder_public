
const mainAwc0069a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = -1;
	let max = -1;
	for(let i = 0; i < n; i++) {
		const as = stdins[1 + i].trim().split(" ").map(Number);
		let value = 0;
		for(let j = 1; j < m; j++) {
			value += Math.abs(as[j - 1] - as[j]);
		}
		if ( value > max) {
			ans = i + 1
			max = value;
		}
	}
	console.log(ans);
}

mainAwc0069a();
