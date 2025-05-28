
const mainAbc234c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	let k = BigInt(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let num: string = '';
	while (k > 0n) {
		num = (k % 2n).toString() + num;
		k = k / 2n;
	}
	console.log(num.replaceAll('1', '2'));
}

mainAbc234c();
