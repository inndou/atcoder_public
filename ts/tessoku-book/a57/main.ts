
const mainTessokuA57 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, q] = stdins[0].trim().split(" ").map(Number);
	const as = stdins[1].trim().split(" ");
	for(let i = 0; i < as.length; i++) {
		as[i] = as[i] - 1;
	}
//	let as = [];

	const LEVEL = 30;
	const doubles: number[][] = Array.from({length: LEVEL + 1}, () => Array(as.length).fill(0));
	doubles[0] = as;
	for(let i = 1; i <= LEVEL; i++) {
		for(let j = 0; j < as.length; j++) {
			doubles[i][j] = doubles[i - 1][doubles[i - 1][j]];
		}
	}

	// console.log(stdins)
	// console.log(doubles[0]);
	// console.log(doubles[1]);
	// console.log(doubles[2]);
	// console.log(doubles[3]);
	// console.log(doubles[4]);

	for(let i = 0; i < q; i++) {
		const [x, y] = stdins[2 + i].trim().split(" ").map(Number);
		const bit = y.toString(2);
		// console.log(bit)
		// let pos = x - 1;
		let pos = x - 1;
		// for(let j = bit.length - 1; j >= 0; j--) {
		for(let j = 0; j < bit.length; j++) {
			if(bit[bit.length - j - 1] === '1') {
				pos = doubles[j][pos];
			}
		}
		console.log(pos + 1)
	}
	// console.log(doubles[0])
	// console.log(doubles[1])
	// console.log(doubles[2])







}

mainTessokuA57();
