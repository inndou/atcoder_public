
const mainAwc0039a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	// const n = Number(stdins[0].trim());
	const [n, m, q] = stdins[0].trim().split(" ").map(Number);
// 	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const pcs = [];
	for(let i = 0; i < m; i++) {
		const [p, c] = stdins[i + 1].trim().split(" ");
		// console.log(p, c)
		pcs[Number(p) - 1] = c;
	}
	// console.log(pcs)
	loop: for(let i = 0; i < q; i++) {
		const t = stdins[i + 1 + m].trim();
		// console.log(t)
		for(let j = 0; j < t.length; j++) {
			// console.log(pcs[j], t[j])
			if((j in pcs) && pcs[j] !== t[j]) {
				console.log("No")
				continue loop;
			}
		}
		console.log("Yes")
	}
}

mainAwc0039a();
