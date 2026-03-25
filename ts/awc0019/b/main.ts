
const mainAws0019b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = 0;
	for(let i = 0; i < n; i++) {
		const s = stdins[i + 1].trim();
		let cnt = 0
		for(let j = 0;  j < s.length; j ++)  {
			if(s[j] === '!') {
				cnt++;
			}
		}
		if(cnt >= k) {
			ans++;
		}
	}
	console.log(ans)
}

mainAws0019b();
