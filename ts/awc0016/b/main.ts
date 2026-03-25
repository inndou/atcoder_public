
const mainAwc0016b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, t] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let sum = 0;
	for(let i = 0; i < n; i++) {
		const [a, c] = stdins[1 + i].trim().split(" ").map(Number);
		if(t > a) {
			sum += (t - a) * c
		}
	}
	console.log(sum)
}

mainAwc0016b();



