
const mainTessokuA44 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [n, q] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];


	const as = [...Array(n).keys()].map((x: number) => x + 1);
	let isReverse = false;
	for(let i = 0; i < q; i++) {
		const queries = stdins[i + 1].trim().split(" ");

		if(queries[0] === '1') {
			const x = Number(queries[1]) - 1;
			const y = Number(queries[2]);
			if(isReverse) {
				as[n - x - 1] = y;
			} else {
				as[x] = y;
			}
		} else if(queries[0] === '2') {
			isReverse = !isReverse;
		} else {
			const x = Number(queries[1]) - 1;
			if(isReverse) {
				console.log(as[n - x - 1])
			} else {
				console.log(as[x])
			}
		}
	}

}

mainTessokuA44();
