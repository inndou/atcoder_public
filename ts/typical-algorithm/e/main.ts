
const mainTypicalAlgorithmE = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const dists: number[][] = Array.from({length: n}, () => []);
// 	const dists = Array.from({length: n}, () => Array(n).fill(Number.MAX_SAFE_INTEGER));
	for(let i = 0; i < n; i++) {
		for (let j = 0; j < n; j++) {
			if(i == j) {
				dists[i][j] = 0;
			} else {
				dists[i][j] = Number.MAX_SAFE_INTEGER;
			}
		}
	}
	for(let i = 0; i < m; i++) {
		const [u, v, c] = stdins[i + 1].trim().split(" ").map(Number);
		dists[u][v] = c;
	}

	for(let i = 0; i < n; i++) {
		for(let j = 0; j < n; j++) {
			for (let k = 0; k < n; k++) {
				dists[j][k] = Math.min(
					dists[j][k],
					dists[j][i] + dists[i][k]
				);
			}
		}
	}

	let ans = 0;
	for(let i = 0; i < n; i++) {
		for (let j = 0; j < n; j++) {
			ans += dists[i][j];
		}
	}
	console.log(ans);
}

mainTypicalAlgorithmE();
