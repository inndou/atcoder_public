
const mainAws0018b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
	const cs = stdins[1].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let ans = 0;
	for(let i = 0; i < n; i++) {
		const [k] = stdins[2 + i * 2].trim().split(" ").map(Number);
		const ps = stdins[3 + i * 2].trim().split(" ");

		const peoples: Record<number, number> = {}
		for(let j = 0; j < k; j++) {
			const p = ps[j];
			peoples[p - 1] ??= 0 ;
			peoples[p - 1]++;
		}
		// console.log(peoples)
		for(const keyValue of Object.entries(peoples)) {
			const [key, value] = keyValue;
			// console.log(keyValue)
			if(cs[key] >= value) {
				ans += Number(value);
			}
		}
		// console.log(ans)
	}
	console.log(ans)
}

mainAws0018b();
