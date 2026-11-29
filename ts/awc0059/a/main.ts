
const mainAwc0059a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	for(let i = 1; i < n; i++) {
		const aPre = as[i - 1];
		const a = as[i];
		if(aPre !== 0 && a !== 0) {
			if(aPre === a) {
			} else if(aPre > a) {
				as[i - 1] += Math.floor(a / 2);
				as[i] = 0;
			} else {
				as[i - 1] = 0;
				as[i] += Math.floor(aPre / 2);
			}
		}
	}
	// console.log(as)
	let ans = 0;
	for(let i = 0; i < n; i++) {
		if(as[i] > 0) {
			ans++;
		}
	}
	console.log(ans)
}

mainAwc0059a();
