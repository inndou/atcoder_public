
function bisec_left(arr: number[], n: number) {
	let ok = -1;
	let ng = arr.length
	while (ng - ok > 1) {
		const mid = Math.floor((ok + ng) / 2);
		if (arr[mid] >= n) {
			ok = mid;
		} else {
			ng = mid;
		}
	}
	return ++ok;
}


const mainAbc228c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
	const ps = stdins.slice(1, n + 1).map((stdin: string) => {
		return stdin.trim().split(" ").map(Number);
	});

	const dists: number[] = Array(n).fill(0)
	for(let i = 0; i < n; i++) {
		for(let j = 0; j < 3; j++) {
			dists[i] += ps[i][j];
		}
	}

	console.log(dists)
	const k_value = dists[k] + 1;
	const ans = bisec_left(dists, k_value);

}

mainAbc228c();
