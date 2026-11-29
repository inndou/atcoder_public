
const mainAwc0036b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const q = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const set = new Set()
	for(let i = 0; i < q; i++) {
		const [t, x] = stdins[i + 1].trim().split(" ").map(Number);
		if(t === 1) {
			set.add(x);
		} else {
			if(set.has(x)) {
				console.log("Yes")
			} else {
				console.log("No")
			}
		}
	}
}

mainAwc0036b();
