
const mainAbc235c = () => {
	{
		const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
		const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
		const [n, q] = stdins[0].trim().split(" ").map(Number);
		const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
		const maps: Map<number, number[]> = new Map();
		for(let i = 0; i < n; i++) {
			const a = as[i] - 1;
			let values = maps.get(a);
			if(typeof values === "undefined") values = [];
			values.push(i);
			maps.set(a, values)
		}

		for(let i = 0; i < q; i++) {
			let [x, k] = stdins[i + 2].trim().split(" ").map(Number);
			x--; k--;
			const values = maps.get(x);
			if(typeof values === "undefined" || typeof values[k] === "undefined") {
				console.log(-1);
				continue;
			}
			console.log(values[k] + 1)
		}
	}
}

mainAbc235c();
