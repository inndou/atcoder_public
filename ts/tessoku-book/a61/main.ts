
// function dfsTessokuA61(
// 	graphs: number[][],
// 	node: number
// ) {
// 	const anss = [];
// 	anss.push(node + 1);
//
// 	const neighborNodes = graphs[node];
// 	for(const neighborNode of neighborNodes) {
//
// 		anss
// 	}
// }

const mainTessokuA61 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);

	const graphs: number[][] = Array.from({length: n}, () => [])
	for(let i = 0; i < m; i++) {
		let [a, b] = stdins[i + 1].trim().split(" ").map(Number);
		a--; b--;
		graphs[a].push(b + 1);
		graphs[b].push(a + 1);
	}

	// console.log(graphs)
	for(let i = 0; i < n; i++) {
		console.log(`${i + 1}: {${graphs[i].join(", ")}}`)
	}





//	const as = stdins[0].trim().split(" ");
// 	const graphs: number[][] = Array.from({"length": n}, () => [])
// 	for(let i = 0; i < m; i++) {
// 		const [a, b] = stdins[i + 1].trim().split(" ").map(Number);
// 		graphs[a - 1].push(b - 1)
// 		graphs[b - 1].push(a - 1)
// 	}
//
// 	for(let i = 0; i < n; i++) {
// 		const tmps: number[] = [];
// 		for(const j of graphs[i]) {
// 			tmps.push(j + 1) // 1indexedに戻す
// 		}
// 		const text = tmps.join(", ")
// 		console.log(`${i + 1}: {${text}}`)
// 	}
//
// 	let a: number = 1;

}

mainTessokuA61();
