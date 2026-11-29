
const mainAwc0070c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const mod = 10 ** 9 + 7;

	const s = stdins[1].trim();
	let ans = 0;
	const dps = Array(n + 1).fill(0)
	dps[0] = 1;
	for(let i = 1; i <= n; i++) {
		if(s[i - 1] === '#') {
			continue;
		}

		if(i >= 3) {
			dps[i] = (dps[i - 1] + dps[i - 2] + dps[i - 3]) % mod
		} else if(i >= 2) {
			dps[i] = (dps[i - 1] + dps[i - 2]) % mod
		} else {
			dps[i] = (dps[i - 1]) % mod
		}
	}
	console.log(dps[n])
}

mainAwc0070c();
