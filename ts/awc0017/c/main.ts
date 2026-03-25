
const mainAwc0017c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, q] = stdins[0].trim().split(" ").map(Number);
	const cs = stdins[1].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const values = Array.from({length: n - 1}, () => 0);
	for(let i = 0; i < n - 1; i++) {
		if(cs[i] === cs[i + 1]) {
			values[i]++;
		}
	}
	const cums = Array(n).fill(0);
	for(let i = 1; i < n; i++) {
		cums[i] = cums[i - 1] + values[i - 1];
	}

	const anss = [];
	for(let i = 0; i < q; i++) {
		const [l, r] = stdins[i + 2].trim().split(" ").map(Number);
		anss.push(cums[r - 1] - cums[l - 1])
		// console.log(cums[l - 1] - cums[r - 1])
	}
	console.log(anss.join(" "))
}

mainAwc0017c();
