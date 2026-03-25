
const generateAllPrimesTessokuA26 = (n: number): number[] => {
	const isPrimes: boolean[] = Array(n + 1).fill(true);
	isPrimes[0] = false;
	isPrimes[1] = false;
	for (let i = 2; i * i <= n; i++) {
		if (isPrimes[i]) {
			for (let j = i * i; j <= n; j += i) {
				isPrimes[j] = false
			}
		}
	}

	const Primes: number[] = [];
	isPrimes.forEach((isPrime, prime) => {
		if (isPrime) {
			Primes.push(prime)
		}
	});

	return Primes;
}

const isPrimeTessokuA26 = (n: number)  => {
	for(let i = 2; i * i <= n; i++) {
		if(n % i === 0) {
			return false;
		}
	}
	return true;
}

function generateSmallPrimeFactorsTessokuA26(n: number): number[] {
	const smallPrimeFactors = [...Array(n + 1).keys()].map(x => x)
	for(let i = 2; i * i <= n; i++) {
		if(smallPrimeFactors[i] === i) {
			for (let j = i * i; j <= n; j += i) {
				smallPrimeFactors[j] = i;
			}
		}
	}
	return smallPrimeFactors;
}

function primeFactorizationTessoku26(n: number) {
	// TODO エラトステネスの篩
	// TODO 素因数分解の回数が少ない場合、ループを利用したほうが高速
	const primeFactors: Record<number, number> = {};
	for(let i = 2; i * i <= n; i++){
		// TODO あえてループ更新の最大値nを割っている
		while(n % i === 0) {
			n /= i;
			primeFactors[i] ??= 0;
			primeFactors[i]++;
		}
	}

	if(n > 1) {
		primeFactors[n] ??= 0;
		primeFactors[n]++;
	}
	return primeFactors;
}


function primeFactorizationFromSPFTTessoku26(n: number) {
	const smallPrimeFactors = generateSmallPrimeFactorsTessokuA26(n);
	const primeFactorMap: Map<number, number> = new Map()
	while (n > 1) {
		if(primeFactorMap.has(smallPrimeFactors[n])) {
			const value = primeFactorMap.get(smallPrimeFactors[n]);
			if(typeof value !== "undefined") {
				primeFactorMap.set(smallPrimeFactors[n], value + 1);
			}
		} else {
			primeFactorMap.set(smallPrimeFactors[n], 1);
		}
		n /= smallPrimeFactors[n];
	}
	return primeFactorMap;
}



const mainTessokuA26 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const q = Number(stdins[0]);

	const xs = [];
	for(let i = 0; i < q; i++) {
		const x = Number(stdins[1 + i]);
		xs.push(x);
	}

	console.log(generateSmallPrimeFactorsTessokuA26(20))
	console.log(primeFactorizationFromSPFTTessoku26(23))
	console.log(primeFactorizationTessoku26(23))

	// const xMax = xs.reduce((x, y) => Math.max(x, y))
	// const primes = generateAllPrimesTessokuA26(xMax)
	// // console.log(primes)
	// const primeSet = new Set(primes)
	//
	// for(let i = 0; i < q; i++) {
	// 	if(primeSet.has(xs[i])) {
	// 		console.log("Yes");
	// 	} else {
	// 		console.log("No");
	// 	}
	// }

}


mainTessokuA26();

	// console.log(generateSmallPriceFactorsTessokuA26(10))
	// console.log(primeFactorizationFromSPFTessokuA26(10))
	// console.log(generatePrimesTessokuA26(10));
	// console.log(generatePrimesTessokuA26(17));
	// const primeSmallFactors = generateSmallPriceFactorsTessokuA26(300000);

	//
	//
	// for (let i = 0; i < q; i++) {
	// 	const x = Number(stdins[i + 1]);
	// 	if (primeSmallFactors[x] === x) {
	// 		console.log("Yes")
	// 	} else {
	// 		console.log("No")
	// 	}
	// }
	// for (let i = 0; i < q; i++) {
	// 	const x = Number(stdins[i + 1]);
	// 	if (isPrime(x)) {
	// 		console.log("Yes")
	// 	} else {
	// 		console.log("No")
	// 	}
	// }
// }




// function isPrime(x: number): boolean {
// 	for(let i = 2; i * i <= x; i++ ) {
// 		if(x % i === 0) {
// 			return false;
// 		}
// 	}
//
// 	return true
// }

// function generateSmallPriceFactorsTessokuA26(n: number) {
// 	const smallPriceFactors = [...Array(n + 1).keys()]
// 	for(let i = 2; i * i <= n; i++) {
// 		if(smallPriceFactors[i] === i) {
// 			for(let j = i * i; j <= n; j += i) {
// 				if(smallPriceFactors[j] === j) {
// 					smallPriceFactors[j] = i;
// 				}
// 			}
// 		}
// 	}
// 	return smallPriceFactors;
// }
//
// function primeFactorizationFromSPFTessokuA26(n: number) {
// 	const primeSmallFactors = generateSmallPriceFactorsTessokuA26(300000);
// 	const factors = new Map()
// 	while (n > 1) {
// 		const factor = primeSmallFactors[n];
// 		n = Math.floor(n / factor);
// 		console.log(factor)
// 		if(factors.has(factor)) {
// 			factors.set(factor, factors.get(factor) + 1)
// 		} else {
// 			factors.set(factor, 1);
// 		}
// 	}
//
// 	return factors;
// }
//
// function generatePrimesTessokuA26(n: number): number[] {
// 	const isPrimes = Array(n + 1).fill(true);
// 	isPrimes[0] = false;
// 	isPrimes[1] = true;
// 	for(let i = 2; i * i <= n; i++) {
// 		if(isPrimes[i]) {
// 			for(let j = i * i; j <= n; j += i) {
// 				isPrimes[j] = false;
// 			}
// 		}
// 	}
//
// 	const primes: number[] = [];
// 	isPrimes.forEach((value: boolean, key: number) =>  {
// 		if(value) {
// 			primes.push(key)
// 		}
// 	})
//
// 	return primes;
// }
