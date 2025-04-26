
const mainTessokuAbc216c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	let n: bigint = BigInt(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = "";
	while (n > 0n) {
		if(n % 2n === 0n) {
			// console.log(1, n)
			n = n / 2n;
			ans = "B" + ans;
		} else {
			// console.log(2, n)
			n -= 1n;
			ans = "A" + ans;
		}
	}

	console.log(ans)

}

mainTessokuAbc216c();
