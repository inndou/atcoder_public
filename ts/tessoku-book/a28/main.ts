
const mainTessokuA28 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0]);
//	const [n, m] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];

	const mod = 10000;
	let ans = 0;
	for(let i = 0; i < n; i++) {
		const [t, a] = stdins[i + 1].trim().split(" ")
		if(t == "+") {
			ans = (ans + Number(a)) % mod;
		} else if(t == "-") {
			ans = (ans - Number(a) + mod) % mod;
		} else {
			ans = (ans * Number(a)) % mod;
		}
		console.log(ans)
	}
}

mainTessokuA28();
