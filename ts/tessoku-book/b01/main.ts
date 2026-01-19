
const mainTessokuB01 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [a, b] = stdins[0].trim().split(" ").map(Number);

	console.log(a + b)
	// console.log(a + b);
}

mainTessokuB01();
