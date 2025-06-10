
const mainAbc229c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
// 	const [n, w] = stdins[0].trim().split(" ").map(BigInt);
	const [nStr, wStr] = stdins[0].trim().split(" ");
	const n = Number(nStr);
	const w = BigInt(wStr);
//	const as = stdins[0].trim().split(" ");
	const as: bigint[][] = stdins.slice(1, n + 1).map((stdin: string): bigint[] => {
		return stdin.trim().split(" ").map(BigInt);
	});

	as.sort((x: bigint[], y: bigint[]) => {
		const result =  Number(y[0] - x[0]);
		return result
	})
	let tasteSum = 0n;
	let weightSum = 0n;
	for(let i = 0; i < n; i++) {
		const [taste, weight] = as[i];
		if(weightSum + weight < w) { // ok
			tasteSum += taste * weight;
			weightSum += weight;
		} else {
			const weightRemain = w - weightSum;
			tasteSum += taste * weightRemain;

			break;
		}
	}
	console.log(tasteSum.toString());
}

mainAbc229c();
