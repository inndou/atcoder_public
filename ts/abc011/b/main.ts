
const mainAbc011 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const ans = stdin.charAt(0).toUpperCase() + stdin.slice(1).toLowerCase();

	console.log(ans)
}

mainAbc011();
