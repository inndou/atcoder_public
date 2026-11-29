
const mainAwc0034c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k, t, c] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const imos = Array(n).fill(0)
	let sum = 0;
	let ans = 0;
	for(let i = 0; i < n;i++){
		sum += imos[i]
		const value = t - as[i] - sum
		console.log(sum, value)
		if(value <= 0) {
			imos[i] += -value
			ans += -value;
			console.log(ans)
			if(i + k < n) {
				imos[i + k] += value
			}
		}
	}
	// console.log(imos)
	// console.log(sum)
	console.log(ans * c)
}

mainAwc0034c();
