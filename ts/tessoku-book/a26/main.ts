
// function isPrime(x: number): boolean {
// 	for(let i = 2; i * i <= x; i++ ) {
// 		if(x % i === 0) {
// 			return false;
// 		}
// 	}
//
// 	return true
// }

function generateSmallPriceFactorsTessokuA26(n: number) {
	const smallPriceFactors = [...Array(n + 1).keys()]
	for(let i = 2; i * i <= n; i++) {
		if(smallPriceFactors[i] === i) {
			for(let j = i * i; j <= n; j += i) {
				if(smallPriceFactors[j] === j) {
					smallPriceFactors[j] = i;
				}
			}
		}
	}
	return smallPriceFactors;
}

function primeFactorizationFromSPFTessokuA26(n: number) {
	const primeSmallFactors = generateSmallPriceFactorsTessokuA26(300000);
	const factors = new Map()
	while (n > 1) {
		const factor = primeSmallFactors[n];
		n = Math.floor(n / factor);
		console.log(factor)
		if(factors.has(factor)) {
			factors.set(factor, factors.get(factor) + 1)
		} else {
			factors.set(factor, 1);
		}
	}

	return factors;
}

function generatePrimesTessokuA26(n: number): number[] {
	const isPrimes = Array(n + 1).fill(true);
	isPrimes[0] = false;
	isPrimes[1] = true;
	for(let i = 2; i * i <= n; i++) {
		if(isPrimes[i]) {
			for(let j = i * i; j <= n; j += i) {
				isPrimes[j] = false;
			}
		}
	}

	const primes: number[] = [];
	isPrimes.forEach((value: boolean, key: number) =>  {
		if(value) {
			primes.push(key)
		}
	})

	return primes;
}


const mainTessokuA26 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const q = Number(stdins[0]);

	// console.log(generateSmallPriceFactorsTessokuA26(10))
	// console.log(primeFactorizationFromSPFTessokuA26(10))
	// console.log(generatePrimesTessokuA26(10));
	// console.log(generatePrimesTessokuA26(17));

	const primeSmallFactors = generateSmallPriceFactorsTessokuA26(300000);
	for (let i = 0; i < q; i++) {
		const x = Number(stdins[i + 1]);
		if (primeSmallFactors[x] === x) {
			console.log("Yes")
		} else {
			console.log("No")
		}
	}
	// for (let i = 0; i < q; i++) {
	// 	const x = Number(stdins[i + 1]);
	// 	if (isPrime(x)) {
	// 		console.log("Yes")
	// 	} else {
	// 		console.log("No")
	// 	}
	// }
}

mainTessokuA26();

//	constkkkkuu [n, m] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
// 	for(let i = 0; i < q; i++) {
// 		const x = Number(stdins[i + 1]);
//
// 		if(isPrime(x)) {
// 			console.log('Yes');
// 		} else {
// 			console.log('No');
// 		}
// 	}
//  }
//
// function isPrime(x: number): boolean {
// 	let isPrime = true;
// 	for(let i = 2; i * i <= x; i++) {
// 		if(x % i === 0) {
// 			isPrime = false;
// 		}
// 	}
//
// 	return isPrime;
//
// }

