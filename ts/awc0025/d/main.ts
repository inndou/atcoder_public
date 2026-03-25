
const mainAwc0025d = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [n, s, q] = stdins[0].trim().split(" ").map(Number);
	const xs: number[] = stdins[1].trim().split(" ").map(Number);
	const indexPoss: number[][] = []
	for(let i = 0; i < n; i++) {
		const x = xs[i];
		indexPoss.push([i, x])
	}
	// console.log(indexPoss)
	indexPoss.sort((x, y) => x[1] - y[1])
	let keyPre = 0
	for (let i = 0; i < n; i++) {
		if (indexPoss[i][0] === s - 1) {
			keyPre = i;
			break
		}
	}
	// console.log(keyPre)
	// return;

	let max
	if(q % 2 === 1) {
		max = 10 ** 5 + 1
	} else {
		max = 10 ** 5
	}
	for(let i = 0; i < max; i++) {
		let distForward = Number.MAX_SAFE_INTEGER
		let distBackword = Number.MAX_SAFE_INTEGER
		let indexForward = 0
		let indexBackword = 0
		if (keyPre - 1 >= 0) {
			distForward = indexPoss[keyPre][1] - indexPoss[keyPre - 1][1]
			indexForward = indexPoss[keyPre - 1][0]
		}
		if( keyPre + 1 < n) {
			distBackword = indexPoss[keyPre + 1][1] - indexPoss[keyPre][1]
			indexBackword = indexPoss[keyPre + 1][0]
		}
		if(distForward === distBackword) {
			if(indexForward < indexBackword) {
				keyPre = keyPre - 1
			} else {
				keyPre = keyPre + 1
			}
		} else if(distForward > distBackword) {
			keyPre = keyPre + 1
		} else {
			keyPre = keyPre - 1
		}
	}

	console.log(keyPre + 1)
}

mainAwc0025d();




