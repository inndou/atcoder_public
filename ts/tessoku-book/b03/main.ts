
const mainTessokuB03 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
	// const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	for(let i = 0; i < n; i++) {
		for(let j = i + 1; j < n; j++) {
			for (let k = j + 1; k < n; k++) {
				if(as[i] + as[j] + as[k] === 1000) {
					console.log('Yes');
					return;
				}
			}
		}
	}

	console.log('No');
	// for(let i = 0; i < n; i++) {
	// 	for(let j = i + 1; j < n; j++) {
	// 		for (let k = j + 1; k < n; k++) {
	// 			if(as[i] + as[j] + as[k] === 1000) {
	// 				console.log('Yes');
	// 				return;
	// 			}
	// 		}
	// 	}
	// }
	//
	// console.log('No');
}


mainTessokuB03();
