
const mainTessokuA37 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [n, m, b] = stdins[0].split(" ").map(Number);
	const as = stdins[1].split(" ").map(Number);
	const cs = stdins[2].split(" ").map(Number);

	let ans = 0;
	const cSum = cs.reduce((x: number, y: number) => x + y);
	// console.log(cSum)
	for(let i = 0; i < n; i++) {
		ans += as[i] * m
		ans += b * m;
		ans += cSum;
	}

	console.log(ans)

// 	const a_sum = as.reduce((a: number, b: number) => a + b);
// 	const b_sum = bs.reduce((a: number, b: number) => a + b);
//
// 	// console.log(a_sum);
// 	// console.log(m);
// 	// console.log(b_sum);
// 	// console.log(n);
// 	// console.log(b);
// 	console.log(a_sum * m + b_sum * n + b * (m * n));
//
// //	let as = [];
// //	for(let i = 0; i < n; i++) {
// //		as.push(stdins[0].split(" "));
// //	}
//
}

mainTessokuA37();
