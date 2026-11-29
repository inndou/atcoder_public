
const mainAwc0064b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	let ta = 0;
	let ao = 0;
	as.sort((x, y) => y - x);
	for(let i = 0; i < n; i++) {
		if(i % 2 == 0) {
			ta += as[i];
		} else {
			ao += as[i];
		}
	}
	console.log(ta - ao);
}

mainAwc0064b();
