
const mainAwc0036a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
// 	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const ss = [];
	for(let i = 0; i < n; i++) {
		const ass = stdins[i + 1].trim().split(" ").map(Number);
		ss.push(ass.slice(1));
	}
	// console.log(ss)
	const q = Number(stdins[n + 1].trim());
	let ans = 0;
	for(let i = 0; i < q; i++) {
		let [v, d] = stdins[i + n + 2].trim().split(" ").map(Number);
		v--;d--;
		if(ss[v][d] === 0) {
			ans++;
		} else {
			ss[v][d]--;
		}
	}
	for(let i = 0; i < n; i++) {
		console.log(ss[i].join(" "))
	}
	console.log(ans)
}

mainAwc0036a();
