
const mainAwc0026c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, t, e] = stdins[0].trim().split(" ").map(BigInt);
	const ps: number[] = stdins[1].trim().split(" ").map(Number);
	ps.sort((x, y) => x - y);
	const pBigInts = ps.map(BigInt)


	let sum = 0n;
	let ans = 0;
	for(let i = 0; i < n; i++) {
		if(sum + (t * pBigInts[i]) <= e) {
			sum += t * pBigInts[i]
			ans++;
		}
	}
	console.log(ans)
}

mainAwc0026c();
