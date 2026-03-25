
const mainAwc0029a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, p, b, k] = stdins[0].trim().split(" ").map(Number);
	const cs: number[] = stdins[1].trim().split(" ").map(Number);

	let ans = 0;
	for(let i = 0; i < n; i ++) {
		const c = cs[i];
		if(c >= k) {
			ans += c * (p + b)
		} else {
			ans += c * (p)
		}
	}
	console.log(ans)
}

mainAwc0029a();



