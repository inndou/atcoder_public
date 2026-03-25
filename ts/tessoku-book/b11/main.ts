
const mainTessokuB11 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, x] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const as: number[] = stdins[1].trim().split(" ").map(Number);
	// console.log(as)

	let ok = -1;
	let ng = as.length
	while (ng - ok > 1) {
		const mid = Math.floor((ok + ng) / 2);
		// console.log(mid)
		if (as[mid] < x) {
			ok = mid;
		} else {
			ng = mid;
		}
	}

	console.log(ok + 2);

}

mainTessokuB11();













