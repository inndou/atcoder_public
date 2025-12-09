
const mainTessokuA38 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [d, n] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];

	const dists = Array(d).fill(24);
	for(let i = 0; i < n; i++) {
		let [l, r,　h] = stdins[i + 1].split(" ").map(Number);
		l--; r--
		for(let j = l; j <= r; j++) {
			dists[j] = Math.min(dists[j], h);
		}
	}
	console.log(dists.reduce((x, y) => x + y))


// 	const dists = Array(d).fill(Number.MAX_SAFE_INTEGER);
// 	for(let i = 0; i < n; i++) {
// 		const [l, r, h] = stdins[i + 1].split(" ").map(Number);
// 		for(let j = 1; j <= d; j++) {
// 			if(j >= l && j <= r) {
// 				dists[j - 1] = Math.min(dists[j - 1], h);
// 			}
// 		}
// 	}
//
// 	let ans = 0;
// 	for(let i = 0; i < d; i++) {
// 		if(dists[i] === Number.MAX_SAFE_INTEGER) {
// 			ans += 24
// 		} else {
// 			ans += dists[i];
// 		}
// 	}
//
// 	console.log(ans);
}

mainTessokuA38();
