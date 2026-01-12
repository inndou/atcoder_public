
const mainTessokuA43 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [n, l] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];


	let ans = 0;
	for (let i = 0; i < n; i++) {
		const [a, b] = stdins[i + 1].split(" ");
		if (b === "E") {
			// console.log(a, b)
			ans = Math.max(ans, (l - Number(a)))
		} else {
			// console.log(a, b)
			ans = Math.max(ans, Number(a))
		}
	}

	console.log(ans);
}

mainTessokuA43();








	// let ans = 0;
	// for(let i = 0; i < n; i++) {
	// 	const [a, b] = stdins[i + 1].split(" ");
	// 	if(b === 'E') {
	// 		ans = Math.max(ans, l - a);
	// 	} else {
	// 		ans = Math.max(ans, a);
	// 	}
	// }
	//
	// console.log(ans)
// }

