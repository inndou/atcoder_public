
const mainAwc0056b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = 0;
	as.sort((x, y) => y - x);
	// console.log(as.slice(0, k))
	// console.log(as.slice(k))
	if(k !== 0) {
		ans += as.slice(0, k).reduce((x, y) => x + Math.floor(y / 2), 0)
	}
	// console.log(ans)
	if(n !== k) {
		ans += as.slice(k).reduce((x, y) => x + y)
	}
	console.log(ans);

}

mainAwc0056b();
