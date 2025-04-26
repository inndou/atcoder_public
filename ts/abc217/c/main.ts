
const mainTessokuAbc217c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const ps = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let p_inverseds: number[] = [];
	ps.forEach((value: number, key: number) => {
		p_inverseds[value - 1] = key + 1;
	});

	console.log(p_inverseds.join(" "))
	// const p_inverseds = ps.map((value:number, key:number) => key)
	// console.log(p_inverseds.join(" "));
}

mainTessokuAbc217c();
