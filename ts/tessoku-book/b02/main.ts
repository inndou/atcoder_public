
const mainTessokuB02 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, x] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	for(let i = 0; i < n; i++) {
		let a = as[i];
		if(a === x) {
			console.log("Yes");
			return;
		}
	}
	console.log("No");
}

mainTessokuB02();













