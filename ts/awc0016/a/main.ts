
const mainAwc0016a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let cnt = 0;
	let sum = 0;
	for(let i = 0; i < n; i++) {
		const [a, b] = stdins[1 + i].trim().split(" ").map(Number);
		if (a - b > 0) {
			cnt ++;
			sum += a - b;
		}
	}
	console.log(cnt, sum);
}

mainAwc0016a();





