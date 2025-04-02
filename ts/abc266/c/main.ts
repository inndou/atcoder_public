
const mainAbc266c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [ax, ay] = stdins[0].split(" ").map(Number);
	const [bx, by] = stdins[1].split(" ").map(Number);
	const [cx, cy] = stdins[2].split(" ").map(Number);
	const [dx, dy] = stdins[3].split(" ").map(Number);

	const cos = ((bx - ax) * (dx - ax) + (by - ay) * (dy - ay)) / (Math.sqrt((bx - ax) ** 2 + (by - ay) ** 2) * Math.sqrt((dx - ax) ** 2 + (dy - ay) ** 2))
	console.log(cos);


}

mainAbc266c();
