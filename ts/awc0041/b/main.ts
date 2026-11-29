
const mainAwc0041b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const ws = stdins[1].trim().split(" ");
	const bs = stdins[2].trim().split(" ");

	const cums = Array(m).fill(0);
	for(let i = 1; i < m; i++) {
		cums[i] = Math.max(cums[i - 1], ws[i - 1]);
	}

	// console.log(cums.push(0))
	for(let i = 0; i < n; i++) {
		const b = bs[i];
		const index = bisectRightAwc0041b(cums, b);
		console.log(index)
	}

//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
}

function bisectRightAwc0041b(array: number[], n: number) {
	let ok = -1;
	let ng = array.length;
	while(ng - ok > 1) {
		const mid = Math.floor((ok + ng) / 2)
		if(array[mid] <= n) {
			ok = mid;
		} else {
			ng = mid
		}
	}
	return ng;
}

mainAwc0041b();
