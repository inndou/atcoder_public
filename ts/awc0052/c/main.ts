
const main = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, s] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let dps: Record<number, number> = {}
	dps[0] = 0;
	const dpNexts = dps
	for(let i = 0; i < n; i++) {
		const [v, c] = stdins[i + 1].trim().split(" ").map(Number);
		for(let [key, value] of Object.entries(dps)) {
			let keyNum = Number(key)
			// 追加なし
			dpNexts[keyNum] = Math.max(dpNexts[keyNum], dps[keyNum]);
			// 追加あり
			if(keyNum + value <= s) {
				dpNexts[keyNum + value] = Math.max(dpNexts[keyNum + value], dps[keyNum] + value)
			}
		}
		dps = structuredClone(dpNexts);
	}

}

main();
