
const mainTessokuA27 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [a, b] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}

	const ans = calculateGcd(a, b)
	console.log(ans);
}


function calculateGcd(x: number, y: number) {
	if(x === 0) {
		return y;
	} else {
		return calculateGcd(Math.floor(y % x), x)
	}
}

mainTessokuA27();
