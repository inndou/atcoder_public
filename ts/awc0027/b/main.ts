
const mainAws0027b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
	// const [n, k] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);
	const aMax = as.reduce((x, y) => Math.max(x, y))
	if(as[0] === aMax) {
		console.log(-1)
		return;
	}

	for(let i = 0; i < n; i++ ) {
		const a = as[i];
		if(a === aMax) {
			console.log(i + 1)
			return;
		}
	}
}

mainAws0027b();
