
const mainAwc0026a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);

	let anss = [];
	for(let i = 0; i < n; i ++) {
		if ((i + 1) % k === 0) {
			anss.push(as[i])
		}
	}
	console.log(anss.join(" "))
}

mainAwc0026a();



