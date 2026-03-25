
const mainAwc0019c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
	// const [n, q] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	as.sort((x, y): number => x - y)

	let aPre = -1;
	let ans = 0;
	for(let i = 0; i < n; i++) {
		const a = as[i];
		if(a !== aPre + 1) {
			ans++;
		}
		aPre = a;
	}
	console.log(ans)
}

mainAwc0019c();
