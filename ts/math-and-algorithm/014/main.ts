
function generatePrimesMathAndAlgorithm014(n: number): number[] {
	const isPrimes: boolean[] = Array(n + 1).fill(true)
	isPrimes[0] = false;
	isPrimes[1] = false;
	for(let i = 2; i * i < n; i++) {
		if(!isPrimes[i]) {
			continue;
		}
		for(let j = i * i; j <= n; j += i) {
			isPrimes[j] = false;
		}
	}

	const primes = []
	for(let i = 0; i < n; i++) {
		if(isPrimes[i]) {
			primes.push(i);
		}
	}

	return primes;
}

function primeFactorizationAbc221c(n: number) {
	const factors: Record<number, number> = {};
	const primes = generatePrimesMathAndAlgorithm014(n)
	primes.forEach((prime: number) => {
		let cnt = 0;
		while (n % Number(prime) === 0) {
			n = Math.floor(n / prime)
			cnt++;
		}
		if(cnt > 0) {
			factors[Number(prime)] = cnt;
		}
	})

	return factors;
}




const mainMathAndAlgorithm014 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const n = Number(stdins[0].trim());
//	const [n, m] = stdins[0].trim().split(" ").map(Number);
//	const as = stdins[0].trim().split(" ");
//	const as = stdins.slice(1, n + 1).map((stdin: string) => {
//		return stdin.trim();
//	});

	// const primes = generatePrimesMathAndAlgorithm014(n);
	// console.log(primes)
	const factors = primeFactorizationAbc221c(n);
	const ans: number[] = [];
	for(const [factor, num] of Object.entries(factors)) {
		for(let i = 0; i < num; i++) {
			ans.push(Number(factor));
		}
	}
	console.log(ans.join(" "))
}

mainMathAndAlgorithm014();















