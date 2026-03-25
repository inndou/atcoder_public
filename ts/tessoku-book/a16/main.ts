
const mainTessokuA16 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0]);
//	const [n, m] = stdins[0].split(" ").map(Number);
	const as = stdins[1].split(" ").map(Number);
	const bs = stdins[2].split(" ").map(Number);
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}

	const dps = Array(n).fill(Number.MAX_SAFE_INTEGER)
	dps[0] = 0;
	for(let i = 1; i < n; i++) {
		dps[i] = Math.min(dps[i], dps[i - 1] + as[i - 1])
		if(i >= 2) {
			dps[i] = Math.min(dps[i], dps[i - 2] + bs[i - 2])
		}
	}

	console.log(dps[n - 1])


//
// 	const dps = Array(n).fill(Number.MAX_SAFE_INTEGER);
// 	dps[0] = 0;
// 	for(let i = 0; i < n - 1; i++) {
// 		// 1つ先
// 		dps[i + 1] = Math.min(dps[i] + as[i], dps[i + 1]);
// 		// 2つ先
// 		if(i !== n - 2) {
// 			dps[i + 2] = Math.min(dps[i] + bs[i], dps[i + 2]);
// 		}
// 	}
//
// 	console.log(dps[n - 1]);
}

mainTessokuA16();
