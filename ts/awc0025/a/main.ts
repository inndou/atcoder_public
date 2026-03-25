
const mainAwc0025a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, x] = stdins[0].trim().split(" ").map(Number);
	const as: number[] = stdins[1].trim().split(" ").map(Number);

	let ans = 0;
	as.forEach((a)=> {
		if (a < x) {
			ans++;
		}
	});
	console.log(ans)
}

mainAwc0025a();



