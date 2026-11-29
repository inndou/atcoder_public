
const mainAwc0069b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const values = []
	for(let i = 0; i < n; i++) {
		const [t, c] = stdins[i + 1].trim().split(" ").map(Number);
		values.push(t + c);
	}
	values.sort((x, y) => y - x);
	// console.log(values)
	const ans = values.slice(0, k).reduce((x, y) => x + y);
	console.log(ans);

}

mainAwc0069b();
