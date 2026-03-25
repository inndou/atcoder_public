
const mainAws0026b = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, k] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ").map(Number);

	let tSum = 0;
	let aSum = 0;
	for(let i = 0; i < n; i++) {
		const a = as[i];
		if(tSum + a <= k) {
			tSum += a
		} else {
			aSum += a
		}
	}
	// console.log(tSum, aSum)
	if(tSum > aSum) {
		console.log("Takahashi")
	} else if(tSum < aSum) {
		console.log("Aoki")
	} else {
		console.log("Draw")
	}
}

mainAws0026b();
