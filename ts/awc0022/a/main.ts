
const mainAwc0022a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k, d] = stdins[0].trim().split(" ").map(Number);
	const ws = stdins[1].trim().split(" ").map(Number);

	let ans = 0;
	for(let i = 0; i < n; i ++) {
		const w = ws[i];
		if(w - d * k >= 1 ){
			ans++
		}
	}
	console.log(ans)
}

mainAwc0022a();



