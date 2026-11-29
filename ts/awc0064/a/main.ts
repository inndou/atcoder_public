
const mainAwc0064a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const aSet = new Set();
	for(let i = 0; i < n; i++) {
		let a = as[i];
		if(a >= k) {
			aSet.add(i);
		}
	}

	let sum = 0;
	let ans = 0;
	for(let i = 0; i < n; i++) {
		if(aSet.has(i)) {
			sum++;
		} else {
			if(sum > 0) {
				ans++;
			}
			sum = 0;
		}
	}
	if(sum > 0) {
		ans++
	}
	// console.log(aSet)
	console.log(ans);
}

mainAwc0064a();



