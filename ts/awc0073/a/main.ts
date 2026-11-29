
const mainAwc0073a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
	const bs = stdins[2].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const aSet = new Set();
	for(let i = 0; i< n; i++){
		aSet.add(as[i]);
	}
	let ans = 0;
	for(let i = 0; i < k; i++) {
		if(aSet.has(bs[i])) ans++;
	}
	console.log(ans)
}

mainAwc0073a();
