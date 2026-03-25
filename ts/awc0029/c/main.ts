
const mainAwc0029c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n] = stdins[0].trim().split(" ").map(BigInt);
	let as: number[] = stdins[1].trim().split(" ").map(Number);

	as.sort((x, y) => y - x)
	console.log(as[0] + as[1]);
}

mainAwc0029c();
