
const mainAwc0071a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const s = stdins[0].trim();
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = Number.MIN_SAFE_INTEGER;
	let value = 0;
	for(let i = 0; i < s.length; i++) {
		// console.log(s[i])
		if(s[i] === "(") {
			value++
		} else {
			value--;
		}
		ans = Math.max(ans, value);
	}
	console.log(ans);
}

mainAwc0071a();
