
const mainTessokuB07 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const t = Number(stdins[0].trim());
	const n = Number(stdins[1].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
// 	const as = stdins.slice(2, n + 2).map((stdin: string) => {
// 		return stdin.trim();
// 	});
	const imos: number[] = [...Array(t)].fill(0);
	for(let i = 0; i < n; i++) {
		const [l, r] = stdins[i + 2].trim().split(" ").map(Number);
		imos[l]++;
		imos[r]--;
	}

	let ans = 0;
	imos.forEach((value: number) => {
		ans += value;
		console.log(ans);
	});

}

mainTessokuB07();
