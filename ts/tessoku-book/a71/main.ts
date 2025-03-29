
const mainTessokuA71 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
	const bs = stdins[2].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	as.sort((a: number, b:number) => b - a);
	bs.sort((a: number, b:number) => a - b);

	const anss = [];
	for(let i = 0; i < n; i++) {
		anss.push(as[i] * bs[i])
	}

	const hoge = anss.reduce((x, y) => x + y );

	console.log(hoge)
}

mainTessokuA71();
