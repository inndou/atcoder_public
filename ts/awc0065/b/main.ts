
const mainAwc0065b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, x] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	let sum = 0;
	for(let i = 0; i < n; i++) {
		sum += as[i];
		if(sum >= x) {
			console.log(i + 1);
			return;
		}
	}
	console.log(-1);

}

mainAwc0065b();
