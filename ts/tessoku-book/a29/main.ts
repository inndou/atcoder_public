
const main = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [a, b] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}

	const mod = 1000000007;

	let b_cur = b;
	let mul = 0;
	let rest = 0;
	let ans = 0;

	while (true) {
		b_cur = Math.floor(b_cur / 2);
		if(b_cur === 0) {
			break;
		}
		mul++;
	}
	rest = b % (2 ** mul);
	console.log(mul);
	console.log(rest);

	console.log(ans)
}

main();
