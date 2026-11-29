
const mainAwc0070a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, y, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans1 = 0;
	let ans2 = 0;
	for(let i = 0; i < n; i++) {
		const [a, b, p, q, c] = stdins[1 + i].trim().split(" ").map(Number);
		if(y === p) {
			if(m === q) {
				ans1 += c;
			} else if(m + 1 === q) {
				ans2 += c;
			}
		} else if(y + 1 === p) {
			if(m === 12 && q === 1) {
				ans2 += c;
			}
		}
	}
	console.log(ans1, ans2)
}

mainAwc0070a();
