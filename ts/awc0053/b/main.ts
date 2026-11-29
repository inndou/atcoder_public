
const mainAwc0053b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const xs = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const cumForwards: number[] = Array(n).fill(0);
	for(let i = 1; i < n; i++) {
		const x = xs[i] - xs[i - 1]
		cumForwards[i] = cumForwards[i - 1] + i * x;
	}
	// console.log(cumForwards)
	const cumBackwords: number[] = Array(n).fill(0);
	for(let i = n - 2; i >= 0; i--) {
		const x = xs[i + 1] - xs[i];
		cumBackwords[i] = cumBackwords[i + 1] + (n - i - 1) * x;
	}
	// console.log(cumBackwords)
	let ans = Number.MAX_SAFE_INTEGER;
	for(let i = 0; i < n; i++) {
		ans = Math.min(ans, cumForwards[i] + cumBackwords[i])
	}
	console.log(ans)
}

mainAwc0053b();
