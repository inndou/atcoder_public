
const mainTessokuAwc0071b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
	const s = stdins[1].trim();
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let j = 0;
	const dists = []
	for (let i = 0; i < n;) {
		j = i;
		while (j < n && s[j] === s[i]) {
			j++;
		}
		dists.push([s[i], j - i])
		i = j;
	}
	console.log(dists);
	let ans = 0;
	for(let i = 1; i < dists.length - 1; i++) {
		if(dists[i - 1][0] === dists[i + 1][0]) {
			ans += dists[i - 1][1] * dists[i + 1][1];
		}
	}
	console.log(ans)
}
mainTessokuAwc0071b();
