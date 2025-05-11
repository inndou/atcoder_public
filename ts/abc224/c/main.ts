
const mainTessokuA224c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
	const xys: bigint[][] = stdins.slice(1, n + 1).map((stdin: string) => {
		return stdin.trim().split(" ").map(BigInt);
	});

	let ans = 0;
	for(let i = 0; i < n; i++) {
		for(let j = i + 1; j < n; j++) {
			for (let k = j + 1; k < n; k++) {
				const [x1, y1] = xys[i];
				const [x2, y2] = xys[j];
				const [x3, y3] = xys[k];
				let [xa, ya] = [x2 - x1, y2 - y1];
				let [xb, yb] = [x3 - x1, y3 - y1];
				let area;
				if(xa * yb - xb * ya > 0) {
					area = (xa * yb - xb * ya) / 2n;
				} else {
					area = -(xa * yb - xb * ya) / 2n;
				}
				if(area > 0n) {
					// console.log(i + 1, j + 1, k + 1)
					ans++;
				}
			}
		}
	}
	console.log(ans)
}

mainTessokuA224c();
