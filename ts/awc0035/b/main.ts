
const mainAwc0035b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const ds = stdins[1].trim().split(" ").map(Number);
	const ss = stdins[2].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let sum = 0n;
	for(let i = 0; i < n; i++) {
		const d = ds[i];
		const pos = bisectLeft(ss, d)
		// console.log(d, pos, ss[pos])
		let ans;
		if(pos === 0) {
			ans = ss[0] - d;
		} else if(pos === m) {
			// console.log('hoge')
			ans = d - ss[pos - 1];
		} else {
			ans = Math.min(d - ss[pos - 1], ss[pos] - d)
		}
		// console.log(ans)
		sum += BigInt(ans)
	}

	console.log(sum.toString())
}

function bisectLeft(array: number[], n: number) {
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
	return ok + 1
}

mainAwc0035b();
