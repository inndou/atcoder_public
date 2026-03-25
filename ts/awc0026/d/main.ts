
const mainAwc0026d = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);

	const cumObjs:Record<number, number> = {}
	for(let i = 0; i < n; i++) {
		let [l, r] = stdins[1 + i].trim().split(" ").map(Number);
		l--; r--
		cumObjs[l] ??= 0;
		cumObjs[l]++;
		cumObjs[r] ??= 0;
		cumObjs[r]--;
	}
	const cumArrays: number[][] = []
	for(const [key, value] of Object.entries(cumObjs)) {
		// console.log(key, value)
		cumArrays.push([Number(key), value])
	}

	cumArrays.sort((x, y) => x[0] - y[0])
	// console.log(cumArrays)
	let keyPre = cumArrays[0][0]
	let sum = cumArrays[0][1]
	let ans = 0
	for(let i = 1; i < cumArrays.length; i++) {
		const [key, value] = cumArrays[i]
		const length = key - keyPre
		// console.log(key, value)
		// console.log(sum, length)
		if(sum >= k) {
			ans += length;
		}
		sum += value;
		keyPre = key
	}
	console.log(ans)




}

mainAwc0026d();




