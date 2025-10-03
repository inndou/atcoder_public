
function generatePrimes(n: number): number[] {
	const isPrimes = [...Array(n + 1)].fill(true);
	isPrimes[0] = false;
	isPrimes[1] = false;

	for(let i = 2; i * i <= n; i++) {
		if(isPrimes[i]) {
			for(let j = i * i; j <= n; j += i) {
				isPrimes[j] = false;
			}
		}
	}

	let results = isPrimes.map((value, key) => {
		if(value) {
			return key;
		} else {
			return -1;
		}
	});

	return  results.filter(x => x > 0);
}

function generateDivisors(n: number): number[] {
	const divisors = [];
	for(let i = 1; i * i <= n; i++) {
		if(n % i == 0) {
			if(i === n / i) {
				divisors.push(i);
			} else {
				divisors.push(i);
				divisors.push(n / i);
			}
		}
	}

	divisors.sort((x, y) => x - y);
	return divisors;
}



const mainTessokuB02 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0].trim());
	const [a, b] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	let anss = generateDivisors(100);
	if(anss.filter(x => x >= a && x <= b).join(" ").length > 0) {
		console.log("Yes");
	} else {
		console.log("No");
	}



}

mainTessokuB02();













