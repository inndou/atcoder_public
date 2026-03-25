
const mainAws0016c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, l, r, t] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const pcns: [number, number, number][] = [];
	for(let i = 0; i < n; i++) {
		const [p, c] = stdins[1 + i].trim().split(" ").map(Number);
		if(l <= p && p <= r && c >= t) {
			pcns.push([p, c, i])
		}
	}

	if(pcns.length === 0) {
		console.log(-1);
	} else {
		pcns.sort((x, y) => {
			if(x[0] !== y[0]) {
				return x[0] - y[0];
			} else if(x[1] !== y[1]) {
				return y[1] - x[1];
			} else {
				return x[2] - y[2]
			}
		});

		console.log(pcns[0][2] + 1);
	}
}

mainAws0016c();
