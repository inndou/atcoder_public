
const mainAwc0052b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	for(let i = 0; i <= k; i++) {
		console.log((i + 1 + k) % (n + 1));
	}
	for(let i = n - k; i < n; i++) {
		console.log((i + 1 + k) % (n + 1));
	}
}

mainAwc0052b();
