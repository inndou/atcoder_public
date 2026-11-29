
const mainAwc0033a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const ss = stdins[1].trim()
	const ts= stdins[2].trim()

	// console.log(n, k)
	// console.log(ss)
	// console.log(ts)
	let ans = 0;
	for(let i = 0; i < n; i ++) {
		if(ss[i] !== ts[i]) {
			ans++;
		}
	}
	// console.log(ans)
	console.log(Math.max(ans - k, 0));
}

mainAwc0033a();



