
const mainTessokuAbc223c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
	const abs = stdins.slice(1, n + 1).map((stdin: string) => {
		return stdin.trim().split(" ").map(Number);
	});

	let tSum = 0;
	for(let i = 0; i < abs.length; i++) {
		const [dist, speed] = abs[i];
		tSum += dist / speed;
	}

	const tHalf = tSum / 2;

	tSum = 0;
	let tSumPre = 0;
	let speedCur = 0;
	let distSumPre = 0;
	for(let i = 0; i < abs.length; i++) {
		const [dist, speed] = abs[i];
		tSum += dist / speed;
		speedCur = speed;
		if(tSum >= tHalf) {
			break;
		}
		tSumPre = tSum;
		distSumPre += dist;
	}
	// console.log(tSum);
	// console.log(tSumPre);
	console.log(distSumPre + (tHalf - tSumPre) * speedCur)






	// console.log(abs)

}

mainTessokuAbc223c();
