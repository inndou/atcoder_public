
const mainAwc0043b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const rs: number[] = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	const rSValues = Object.entries(rs);
	rSValues.sort((x, y) => Number(y[1]) - Number(x[1]))
	// console.log(rSValues);

	const uvs: number[][] = Array.from({length: n}, () => [])
	for(let i= 0; i< m; i++){
		let [u, v] = stdins[2 + i].trim().split(" ").map(Number);
		u--; v--
		uvs[u].push(v);
		uvs[v].push(u);
	}

	const pairs: number[] = Array(n).fill(-1)
	rSValues.forEach(rs => {
		uvs[Number(rs[0])].sort((x, y) => x - y);
		if(uvs[Number(rs[0])].length > 0) {
			pairs[Number(	rs[0])] = uvs[Number(rs[0])][0]
			pairs[uvs[Number(rs[0])][0]] = uvs[Number(rs[0])][0]
			delete uvs[Number(rs[0])][0]
			delete uvs[Number(rs[0])][0]
		}
	})

	console.log(pairs[0] + 1)
}

mainAwc0043b();
