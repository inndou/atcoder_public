
function getIndexTessokuA44(x: number, n: number, isRev = false): number{
	if(isRev) {
		return n - x + 1
	} else {
		return x;
	}
}

const mainTessokuA44 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [n, q] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
	const as = [...Array(n).keys()].map(x => x + 1);

	let isRev = false;
	for(let i = 0; i < q; i++) {
		const queries = stdins[i + 1].split(" ").map(Number);
		if(queries[0] === 1) {
			const x = queries[1];
			const y = queries[2];
			as[getIndexTessokuA44(x, n, isRev) - 1] = y;
			// x -> y
		} else if(queries[0] === 2) {
			// rev
			isRev = !isRev;
		} else {
			const x = queries[1];
			// x
			// console.log(x)
			// console.log(getIndexTessokuA44(x, n, isRev))
			// console.log(as)
			// console.log(x, n, isRev, getIndexTessokuA44(x, n, isRev))
			console.log(as[getIndexTessokuA44(x, n, isRev) - 1]);
		}
	}
}

mainTessokuA44();
