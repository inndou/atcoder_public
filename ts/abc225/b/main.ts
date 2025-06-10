
const mainAbc225c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const dists = Array(n).fill(0);
	for(let i = 0; i < n - 1; i++) {
		let [a, b] = stdins[i + 1].trim().split(" ");
		a--; b--;
		dists[a]++;
		dists[b]++;
		if(dists[a] === n - 1 || dists[b] === n - 1) {
			// console.log(dists);
			console.log('Yes');
			return;
		}
	}

	// console.log(dists);
	console.log('No');
}

mainAbc225c();





