
const mainTessokuA26 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const q = Number(stdins[0]);
//	const [n, m] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
	for(let i = 0; i < q; i++) {
		const x = Number(stdins[i + 1]);

		if(isPrime(x)) {
			console.log('Yes');
		} else {
			console.log('No');
		}
	}

}

function isPrime(x: number): boolean {
	let isPrime = true;
	for(let i = 2; i * i <= x; i++) {
		if(x % i === 0) {
			isPrime = false;
		}
	}

	return isPrime;

}

mainTessokuA26();
