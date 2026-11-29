
const mainAwc0052a = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let aPre = 50;
	let len = 1;
	let ans = 0;
	for(let i = 0; i < n; i++) {
		const a = as[i];
		if(a - aPre > 0){
			len++;
		} else {
			len = 1;
		}
		ans = Math.max(ans, len);
		aPre = a;
	}
	console.log(ans);
}

mainAwc0052a();
