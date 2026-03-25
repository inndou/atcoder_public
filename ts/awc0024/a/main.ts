
const mainAwc0024a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, q] = stdins[0].trim().split(" ").map(Number);
	const ss = stdins[1].trim().split(" ").map(Number);

	let ans = 0;
	for(let i = 0; i < q; i ++) {
		const [a, b] = stdins[2 + i].trim().split(" ").map(Number);
		const sa = ss[a - 1]
		const sb = ss[b - 1]
		// console.log(sa, sb)
		if( sa > sb) {
			console.log('Yes')
		} else {
			console.log('No')
		}
	}
}

mainAwc0024a();



