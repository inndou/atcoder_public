
const mainTessokuA02 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, x] = stdins[0].split(" ").map((x: string) => parseInt(x))
	const as = stdins[1].split(" ").map((x: string) => parseInt(x))

	for(const a of as) {
		if(a === x) {
			console.log("Yes");
			return;
		}
	}

	console.log("No");
}

mainTessokuA02();
