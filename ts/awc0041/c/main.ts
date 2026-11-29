
const mainAwc0041c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	as.sort((x, y) => x - y);
	// console.log(as);
	let ans = 0;
	for(let i = 0; i < n; i ++) {
		const a = as[i]
		const value = bisectLeftAwc0041c(as, Math.max(k - a, 0))
		ans += n - value
		if(value <= a) {
			ans--;
		}
		// console.log(value)
	}
	console.log(ans / 2)
}

function bisectLeftAwc0041c(array: number[], n: number) {
	let ok = -1;
	let ng = array.length;
	while(ng - ok > 1) {
		const mid = Math.floor((ok + ng) / 2)
		if(array[mid] < n) {
			ok = mid;
		} else {
			ng = mid
		}
	}
	return ng;
}
mainAwc0041c();
