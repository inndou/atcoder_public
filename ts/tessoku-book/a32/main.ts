
const mainTessokuA32 = () => {
	const stdins = require("fs").readFileSync("/dev/stdin", "utf-8").trim().split("\n")
	const [n, a, b] = stdins[0].split(" ").map(Number);

	const dps = Array(n).fill(false);
	for(let i = 0; i <= n; i++) {
		if(
			(typeof dps[i - a] !== "undefined" && dps[i - a] === false)
			|| (typeof dps[i - b] !== "undefined" && dps[i - b] === false)
		) {
			dps[i] = true;
		}
	}
	// console.log(dps)

	if(dps[n] ===  true) {
		console.log('First');
	} else {
		console.log('Second');
	}





// 	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
// 	const stdins = stdin.split("\n");
// //	const n = Number(stdins[0]);
// 	const [n, a, b] = stdins[0].split(" ").map(Number);
// //	const as = stdins[0].split(" ");
// //	let as = [];
// //	for(let i = 0; i < n; i++) {
// //		as.push(stdins[0].split(" "));
// //	}
//
// 	const dps: boolean[] = Array(100000).fill(false);
// 	for(let i = 0; i < n; i++) {
// 		if(!dps[i]) {
// 			dps[i + a] = true;
// 			dps[i + b] = true;
// 		}
// 	}
//
// 	if(dps[n]) {
// 		console.log('First');
// 	} else {
// 		console.log('Second');
// 	}










	// const dps = Array(n + 1).fill(false); // 先手必勝 true
	//
	// // 先手
	// for(let i = 0; i <= n; i++) {
	// 	if(dps[i - a] === false && i >= a) {
	// 		dps[i] = true
	// 	} else if(dps[i - b] === false && i >= b) {
	// 		dps[i] = true
	// 	}
	// }
	// if(dps[n]) {
	// 	console.log('First')
	// } else {
	// 	console.log('Second')
	// }
}

mainTessokuA32();
