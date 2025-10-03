
const mainTessokuB04 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = stdins[0].trim();
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = 0;
	for(let i = 0; i < n.length; i++) {
		ans = ans * 2 + Number(n[i]);
		// console.log(ans)
	}

	console.log(ans);
}

mainTessokuB04();
