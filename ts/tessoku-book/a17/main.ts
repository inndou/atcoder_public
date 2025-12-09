
const mainTessokuA17 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0]);
//	const [n, m] = stdins[0].split(" ").map(Number);
	const as = stdins[1].split(" ").map(Number);
	const bs = stdins[2].split(" ").map(Number);

	const dps = Array(n).fill(Number.MAX_SAFE_INTEGER);
	dps[0] = 0;
	for(let i = 0; i < n; i++) {
		if(i >= 1) {
			dps[i] = Math.min(dps[i], dps[i - 1] + as[i - 1])
		}
		if(i >= 2) {
			dps[i] = Math.min(dps[i], dps[i - 2] + bs[i - 2])
		}
	}
	console.log(dps)


//
// 	const dps: number[] = Array(n).fill(Number.MAX_SAFE_INTEGER);
// 	dps[0] = 0;
// 	for (let i = 0; i < n - 1; i++) {
// 		// 1つ先
// 		dps[i + 1] = Math.min(dps[i] + as[i], dps[i + 1]);
// 		// 2つ先
// 		if (i !== n - 2) {
// 			dps[i + 2] = Math.min(dps[i] + bs[i], dps[i + 2]);
// 		}
// 	}
//
// 	const rooms: number[] = [];
// 	rooms.push(n)
// 	for (let i = n - 1; i >= 1;) {
// 		// 1つ前
// 		if(dps[i] === dps[i - 1] + as[i - 1]) {
// 			rooms.push(i);
// 			i--;
// 			continue;
// 		}
// 		// 2つ前
// 		if(i !== 1) {
// 			if (dps[i] === dps[i - 2] + bs[i - 2]) {
// 				rooms.push(i - 1);
// 				i -= 2;
// 			}
// 		}
// 	}
//
// 	console.log(rooms.length);
// 	console.log(rooms.reverse().join(" "));
}

mainTessokuA17();
