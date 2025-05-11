
const mainTessokuAbc225c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
	const bs = stdins.slice(1, n + 1).map((stdin: string) => {
		return stdin.trim().split(" ").map(Number);
	});

	// 左上の特定
	loop: for(let k = 1; k <= 7; k++) {
		if(8 - k < m) {
			console.log('No')
			return;
		}

		if ((bs[0][0] - k) % 7 !== 0) {
			// console.log('No');
			// return;
			continue;
		}

		const x = (bs[0][0] - k) / 7 + 1;
		// console.log(x)

		for (let i = 1; i <= n; i++) {
			for (let j = 1; j <= m; j++) {
				if (bs[i - 1][j - 1] !== (i + x - 1 - 1) * 7 + j + k - 1) {
					// console.log('No');
					// return;
					continue loop;
				}
			}
		}

		console.log('Yes');
		return;
	}

	console.log('No');
}

mainTessokuAbc225c();
