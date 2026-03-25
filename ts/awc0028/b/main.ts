
const mainAws0028b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, l, r] = stdins[0].trim().split(" ").map(Number);
	const ts: number[] = stdins[1].trim().split(" ").map(Number);

	let ans = 0;
	let length = 0;
	for(let i = 0; i < n; i++ ) {
		const a = ts[i];
		if(l <= a && a <= r) {
			length++
		} else {
			length = 0;
		}
		ans = Math.max(ans, length)
	}
	console.log(ans)
}

mainAws0028b();
