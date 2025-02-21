
const mainTessokuA28 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0]);
//	const [n, m] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
	let ans = 0;
	for(let i = 0; i < n; i++) {
		const [t, a] = stdins[i + 1].split(" ");
		const a_num = Number(a);
		if(t === '+') {
			ans+=a_num;
		} else if(t === '-') {
			ans-=a_num;
		} else {
			ans*=a_num;
		}
		while (ans < 0) {
			ans += 10000;
		}
		ans = ans % 10000
		console.log(ans);
	}
}

mainTessokuA28();
