
const mainAbc246c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k, x] = stdins[0].trim().split(" ").map(BigInt);
	const as = stdins[1].trim().split(" ").map(BigInt);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let usedK = 0n;
	for(const [key, a] of as.entries()) {
		if(Math.floor(a / x) > 0) {
			if(usedK + Math.floor(a / x) > n) {
				as[key] = a - x * (n - usedK);
				usedK = n;
			} else {
				as[key] = a % x;
				usedK += Math.floor(a / x)
			}
		}
	}
	as.sort((x: bigint, y: bigint) => y - x);

	let ans = 0n;
	for(let i = k - usedK; i < as.length; i++) {
		ans += as[i];
	}
	console.log(ans);
}



mainAbc246c();





