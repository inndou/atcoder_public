
const mainTessokuA35 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const scores = as;
	let isOdd: boolean;
	if(n % 2 === 0) {
		isOdd = true;
	} else {
		isOdd = false;
	}

	dfs(as, !isOdd)
}

function dfs(score: number[], isOdd: boolean) {
	if(score.length === 1) {
		console.log(score[0]);
		return;
	}

	// console.log(score)

	const n = score.length;
	const scoreCurs = Array(n - 1).fill(-1);
	for(let i = 1; i < n; i++) {
		if(isOdd) {
			scoreCurs[i - 1] = Math.min(score[i - 1], score[i]);
		} else {
			scoreCurs[i - 1] = Math.max(score[i - 1], score[i]);
		}
	}
	// console.log(scoreCurs)
	dfs(scoreCurs, !isOdd);
}

mainTessokuA35();
