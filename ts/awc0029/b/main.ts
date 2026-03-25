
const mainAws0029b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, q] = stdins[0].trim().split(" ").map(Number);
	const vs: number[] = stdins[1].trim().split(" ").map(Number);
	for(let i = 0; i < q; i ++) {
		const queries = stdins[2 + i].trim().split(" ").map(Number);
		if(queries[0] === 1) {
			const a = queries[1] - 1;
			const b = queries[2] - 1;
			vs[b] += vs[a]
			vs[a] = 0;
		} else {
			const c = queries[1] - 1;
			console.log(vs[c]);
		}
	}

}

mainAws0029b();
