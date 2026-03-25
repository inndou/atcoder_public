
const mainAwc0028c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n] = stdins[0].trim().split(" ").map(BigInt);
	const ps: number[] = stdins[1].trim().split(" ").map(Number);
	const as: number[] = stdins[2].trim().split(" ").map(Number);
	const bs: number[] = stdins[3].trim().split(" ").map(Number);

	let aSum = 0;
	let bSum = 0;
	let valueMax = 0;
	for(let i = 0; i < n; i++) {
		aSum += as[i];
		bSum += bs[i];

		const value = (ps[i] - bs[i]) + bs[i] - as[i]
		if(value > valueMax) {
			valueMax = value;
		}
	}
	console.log(aSum - bSum + valueMax);
	// console.log(valueMax);
}

mainAwc0028c();
