
const mainTessokuA33 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const result = as.reduce((x, y) => x ^ y)
	if(result === 0) {
		console.log("Second");
	} else {
		console.log("First");
	}
}

mainTessokuA33();
