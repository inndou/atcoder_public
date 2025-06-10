
const mainAbc239c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [x1, y1, x2, y2] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});
	const arr = [
		[2, 1],
		[1, 2],
		[-1, 2],
		[-2, 1],
		[-2, -1],
		[-1, -2],
		[1, -2],
		[2, -1],
	];
	for(let i = 0; i < 8; i++) {
		let x1_cur = x1 + arr[i][0];
		let y1_cur = y1 + arr[i][1];
		for(let j = 0; j < 8; j++) {
			let x2_cur = x2 + arr[j][0];
			let y2_cur = y2 + arr[j][1];

			if(x1_cur === x2_cur && y1_cur === y2_cur) {
				console.log('Yes');
				return;
			}
		}
	}

	console.log('No');
}

mainAbc239c();
