
const mainAws0022b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m, t] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const as = stdins[1].trim().split(" ").map(Number);

	let sum = 0
	for(let i = 0; i < n; i++) {
		if(t - as[i] > 0) {
			sum += t - as[i];
		}
	}
	if(sum > m) {
		console.log(-1)
	} else {
		console.log(sum)
	}
}

mainAws0022b();
