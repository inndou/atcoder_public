
const mainAbc298c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = parseInt(stdins[0]);
	const q = parseInt(stdins[1]);

	// クエリの処理
	const boxCards: Record<number, number[]> = {}
	const cardBoxes: Record<number, number[]> = {}
	for(let k = 2; k < q + 2; k++) {
		const queries = stdins[k].split(" ").map((x: string) => parseInt(x));
		const i = queries[1];

		if(queries[0] === 1) {
			const j = queries[2]; // box
			boxCards[j] ??= [];
			boxCards[j].push(i)
			cardBoxes[i] ??= [];
			cardBoxes[i].push(j)
		} else if(queries[0] == 2) {
			boxCards[i].sort((x, y) => x - y  )
			console.log(boxCards[i].join(" "));
		} else {
			cardBoxes[i] = Array.from(new Set(cardBoxes[i]))
			cardBoxes[i].sort((x, y) => x - y)
			console.log(cardBoxes[i].join(" "));
		}
	}
}

mainAbc298c();
