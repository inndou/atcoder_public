
const mainTessokuA36 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [n, k] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}

	if((n - 1) * (n - 1) >= n && k % 2 == 0) {
		console.log('Yes')
	} else {
		console.log('No')
	}

	// if (k % 2 === 0) {
	// 	console.log("Yes")
	// } else {
	// 	console.log("No")
	// }
}

mainTessokuA36();
