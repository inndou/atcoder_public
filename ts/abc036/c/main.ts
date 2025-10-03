
const mainAbc036 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let as = [];
	for(let i = 0; i < n; i++) {
		as.push(Number(stdins[i + 1].trim()));
	}

	const asTmps = [...as];
	// console.log(as)

	as.sort((x, y) => x - y)
	as = Array.from(new Set(as));
	// console.log(as)

	const revMap = new Map();
	as.forEach((a, index) => {
		revMap.set(a, index);
	});

	// console.log(asTmps)
	asTmps.forEach(a => {
		console.log(revMap.get(a))
	})
}

mainAbc036();
