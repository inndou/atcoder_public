
function dfs(n: number, dps: string[][]): string[] {
	if(n === 1) {
		return ['1'];
	}

	if(typeof dps[n] !== "undefined") {
		return dps[n];
	}

	let resultTotals: string[] = [];
	const result1s = dfs(n - 1, dps);
	result1s.forEach(x => {
		resultTotals.push(x);
	})
	resultTotals.push(n.toString());
	const result2s = dfs(n - 1, dps);
	result2s.forEach(x => {
		resultTotals.push(x);
	})

	dps[n] = resultTotals;
	return resultTotals;
}


const mainAbc247c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	console.log(dfs(n, []).join(" "));
}

mainAbc247c();













