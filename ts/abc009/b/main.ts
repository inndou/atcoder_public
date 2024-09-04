
const mainAbc009b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();

	const [n, ...ss] = stdin.split("\n").map((x: string) => x.trim()).map((x: string) => parseInt(x));
	// console.log(n)
	// console.log(ss)
	const obj: Record<number, number> = {}
	for(const i of ss) {
		obj[i] ??= 0;
		obj[i]++;
	}

	// console.log(obj)

	// console.log(Object.entries(obj))
	const ans = Object.keys(obj).sort((x, y) => (parseInt(y) - parseInt(x)))
	console.log(ans[1])

}

mainAbc009b();
