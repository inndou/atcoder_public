
const mainAws0017b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const as = stdins[1].trim().split(" ");
	const bs = stdins[2].trim().split(" ");

	bs.forEach((b: number) => {
		if(typeof as[b - 2] !== "undefined") {
			as[b - 2]++;
		}
		as[b - 1]++;
		if(typeof as[b] !== "undefined") {
			as[b]++;
		}
	});

	console.log(as.join(" "))
}

mainAws0017b();
