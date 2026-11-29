
const mainAwc0033c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, m, k ,t] = stdins[0].trim().split(" ").map(BigInt);
	let cs: number[] = stdins[1].trim().split(" ").map(Number);
	for(let i = 0; i < n; i++) {
		const [u, v] = stdins[i + 2].trim().split(" ").map(BigInt);
	}
}

mainAwc0033c();
