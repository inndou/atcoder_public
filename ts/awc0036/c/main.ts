
const mainAwc0036c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
// 	console.log(as)
// 	console.log(calc(10, as, n))
// 	console.log(calc(11, as, n))
// 	console.log(calc(12, as, n))
// 	console.log(calc(13, as, n))

	let ok = -1;
	let ng = 10 ** 9;
	while(ng - ok > 1) {
		const mid = Math.floor((ok + ng) / 2);
		const value = calc(mid, as, n);
		// console.log(mid, value)
		if(calc(mid, as, n) > 2) {
			ok = mid;
		} else {
			ng = mid;
		}
	}
	console.log(ok)
}

function calc(m: number, as: number[], n: number): number {
	let ans = 0;
	let sum = 0;
	for(let i = 0; i < n; i++) {
		if(sum + as[i] <= m) {
			sum += as[i];
		} else {
			ans++;
		}
	}
	return ans;
}

mainAwc0036c();
