
function countXWin(x: string, y: string ) {
	if(
		x === "G" && y === "C"
		|| x === "C" && y === "P"
		|| x === "P" && y === "G"
	) {
		return 1;
	} else if(
		x === "G" && y === "G"
		|| x === "C" && y === "C"
		|| x === "P" && y === "P"
	) {
		return 0

	} else {
		return 0
	}
}



const mainAbc222c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");

	const as = stdins.slice(1, n * 2 + 1).map((stdin: string) => {
		return [...stdin.trim()];
	});

	let orderAWinNums: [string[], number, number][] = [];
	for(let num = 0; num < n * 2; num++) {
		const winCount = 0;
		orderAWinNums.push([as[num], num, winCount])
	}
	// console.log(orderAWinNums)


	for(let i = 0; i < m; i++) { // round
		for(let j = 0; j < n; j++) { // pair
			// console.log(as[j * 2][i], as[j * 2 + 1][i])
			let [a_value1s, num1, winCount1] = orderAWinNums[j * 2]
			let [a_value2s, num2, winCount2] = orderAWinNums[j * 2 + 1]
			winCount1 += countXWin(a_value1s[i], a_value2s[i]);
			winCount2 += countXWin(a_value2s[i], a_value1s[i]);
			orderAWinNums[j * 2] = [a_value1s, num1, winCount1];
			orderAWinNums[j * 2 + 1] = [a_value2s, num2, winCount2];
		}

		orderAWinNums.sort((x: [string[], number, number], y: [string[], number, number]) => {
			if(y[2] - x[2] !== 0) {
				return y[2] - x[2];
			} else {
				return x[1] - y[1];
			}
		});
		// console.log(orderAWinNums)
	}


	const anss = orderAWinNums.map(x => x[1] + 1);
	console.log(anss.join("\n"))


	// console.log(as)
}

mainAbc222c();
