
const mainTessokuA02 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, x] = stdins[0].split(" ").map(Number)
	const as: number[] = stdins[1].split(" ").map(Number)

	let hasAns = false;
	as.forEach(a => {
		if(a == x) {
			console.log('Yes');
			hasAns = true;
			return;
		}
		console.log(a)
	})

	if(!hasAns) {
		console.log('No')
	}

	//
	// for(const a of as) {
	// 	if(a === x) {
	// 		console.log("Yes");
	// 		return;
	// 	}
	// }
	//
	// console.log("No");
}

mainTessokuA02();
