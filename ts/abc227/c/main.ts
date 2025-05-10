function sqrt(n: bigint) {
	if (n < 0n) {
		if (n < 0n) throw new Error('Negative not supported');
	} else if(n == 1n) {
		return 1n;
	}

	let ok = 0n;
	let ng = n;

	while (ng - ok > 1n) {
		let mid = (ok + ng) / 2n;
		if(mid ** 2n <= n) {
			ok = mid;
		} else {
			ng = mid;
		}
	}
	return ok;
}

const mainAbc227c = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	// const n = BigInt(stdins[0].trim());
	//
	// let ans:bigint = 0n;
	// for(let i: bigint = 1n; i ** 3n <= n; i++) {
	// 	for(let j = i; j <= sqrt(n / i); j++) {
	// 		// for(let k = j; k <= n / (i * j); k++) {
	// 		// 	ans++;
	// 		// }
	// 		ans += n / (i * j)- j + 1n
	// 	}
	// }
	// console.log(ans.toString())

	const n = Number(stdins[0].trim());

	let ans = 0;
	for(let i  = 1; i ** 3 <= n; i++) {
		for(let j = i; j <= Math.sqrt(n / i); j++) {
			// for(let k = j; k <= n / (i * j); k++) {
			// 	ans++;
			// }
			ans += Math.floor(n / (i * j))- j + 1
		}
	}
	console.log(ans.toString())
}

mainAbc227c();
