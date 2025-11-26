
const mainTessokuA54 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const q = Number(stdins[0].trim());
//	const [n, m] = stdins[0].split(" ").trim().map(Number);
//	const as = stdins[0].trim().split(" ");
//	let as = [];

	const map = new Map();
	for(let i = 0; i < q; i++) {
		const queries = stdins[1 + i].trim().split(" ");
		if(queries[0] === "1") {
			const name = queries[1];
			const score = queries[2];

			map.set(name, score);
		} else {
			const name = queries[1];

			console.log(map.get(name));
		}
	}
}

mainTessokuA54();



// 	const maps: Map<string, number> = new Map()
// 	for(let i = 0; i < q; i++) {
// 		const queries = stdins[i + 1].trim().split(" ");
// 		if(queries[0] === "1") {
// 			const x: string = queries[1];
// 			maps.set(x, Number(queries[2]));
// 		 } else {
// 			const x: string = queries[1];
// 			console.log(maps.get(x))
// 		}
//
// 	}


