


const mainAbc233c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, x] = stdins[0].trim().split(" ").map(BigInt);
//	const as = stdins[0].trim().split(" ");
// 	const as = stdins.slice(1, n + 1).map((stdin: string) => {
// 		return stdin.trim();
// 	});

	const balls: bigint[][] = [];
	for(let i = 0; i < Number(n); i++) {
		const tmps = stdins[i + 1].trim().split(" ").map(BigInt);
		// const l = tmps[0];
		const as: bigint[] = tmps.slice(1);
		balls.push(as)
	}

	// console.log(balls)

	let ans = 0;

	function dfs(i: number, sum: bigint) {
		const as = balls[i];

		// 再起完了条件
		if(i === Number(n)) {
			if(sum === x) {
				ans++;
			}
			return;
		}

		for(let j = 0; j < as.length; j++) {
			dfs(i + 1, sum * as[j])
		}
	}
	dfs(0, 1n);

	console.log(ans);


}

mainAbc233c();






