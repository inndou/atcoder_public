
const mainAbc245c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, k] = stdins[0].trim().split(" ").map((x: string) => parseInt(x));
	const as = stdins[1].trim().split(" ").map((x: string) => parseInt(x));
	const bs = stdins[2].trim().split(" ").map((x: string) => parseInt(x));

	const dps = Array.from({length: n}, () => Array(2).fill(false))
	dps[0][0] = true
	dps[0][1] = true
	for(let i = 1; i < n; i++ ){
		for(let j = 0; j < 2; j++) {
			let value;
			if(j == 0) {
				value = as[i];
			} else {
				value = bs[i];
			}
			if (dps[i - 1][0] === true && Math.abs(as[i - 1] - value) <= k) {
				dps[i][j] = true
			} else if(dps[i - 1][1] === true && Math.abs(bs[i - 1] - value) <= k) {
				dps[i][j] = true
			}
		}
	}

	for(const dp of dps[n - 1]) {
		if (dp === true) {
			console.log('Yes')
			return;
		}
	}
	console.log('No')
}

mainAbc245c();
