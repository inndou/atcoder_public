
const mainAwc0054b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, w] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const imos = Array(n + 1).fill(0);
	for(let i = 0;i < n; i++) {
		const [l, r] = stdins[i + 1].trim().split(" ").map(Number);

	}
}

mainAwc0054b();
