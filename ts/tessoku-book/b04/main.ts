
const mainTessokuB04 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = stdins[0].trim();
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = 0;
	let b = 1;
	for(let i = 0; i < n.length; i++) {
		// console.log(b, ans)
		if (n[n.length - i - 1] === '1') {
			ans += b;
			// ans += ans * b + Number(n[n.length - i - 1])
		}
		b *= 2;
	}
	console.log(ans)


	// let ans = 0;
	// let base = 1;
	// for(let i = 0; i < n.length; i ++) {
	// 	if(n[n.length - i - 1] === '1') {
	// 		ans += base;
	// 	}
	// 	base *= 2;
	// }
	// console.log(ans);

	// let ans = 0;
	// for(let i = 0; i < n.length; i ++) {
	// 	ans = ans * 2 + Number(n[i]);
	// 	// console.log(Number(n[i]), ans);
	// }
	// console.log(ans)


	// let base = 1;
	// let ans = 0;
	// for(let i = n.length - 1; i >= 0; i--) {
	// 	if(n[i] === '1') {
	// 		ans += base;
	// 	}
	// 	base *= 2;
	// }
	//
	// console.log(ans);




	// let ans = 0;
	// for(let i = 0; i < n.length; i++) {
	// 	ans = ans * 2 + Number(n[i]);
	// 	// console.log(ans)
	// }
	//
	// console.log(ans);
}

mainTessokuB04();
