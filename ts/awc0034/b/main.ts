
const mainAwc0034b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const ps = stdins[1].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = 0;
	dfs(0, n, ps, ans);
	console.log(ans)

	function dfs(node: number, n: number, ps: number[], depth: number) {
		if(depth === n) {
			ans = depth;
			return;
		}
		dfs(ps[node - 1], n, ps, depth + 1);
	}
}


mainAwc0034b();


