
const mainTessokuA56 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
	const [n, q] = stdins[0].trim().split(" ").map(Number);
	const s = stdins[1].trim();
	// 数値にする
	const mod = 1000000007n;
	const base  = 100n;

	const hundredToNPowers: bigint[] = []
	hundredToNPowers[0] = 1n
	for(let i = 1; i <= s.length; i++) {
		hundredToNPowers[i] = hundredToNPowers[i - 1] * base % mod;
	}
	console.log(hundredToNPowers);

	const fullHashes: bigint[] = []
	fullHashes[0] = 0n
	for(let i = 1; i <= s.length; i++) {
		fullHashes[i] = (fullHashes[i - 1] * base + BigInt(s[i - 1].codePointAt(0))) % mod;
	}
	console.log(fullHashes)

	for(let i = 0; i < q; i++) {
		let [a, b, c, d] = stdins[i + 2].trim().split(" ").map(Number);
		const hashAB = (fullHashes[b] - fullHashes[a - 1] * hundredToNPowers[b - a + 1] % mod + mod) % mod;
		const hashCD = (fullHashes[d] - fullHashes[c - 1] * hundredToNPowers[d - c + 1] % mod + mod) % mod;
		if(hashAB === hashCD) {
			console.log('Yes');
		} else {
			console.log('No');
		}
	}
	// let str = '';
	// for(let i = 0; i < s.length; i++) {
	// 	console.log(s[i].charCodeAt(0) - 97);
	// }


	// for(let i = 0; i　< q; i++) {
	// 	const [a, b, c, d] = stdins[2 + i].trim().split(" ").map(Number);
	//
	// 	console.log(s)
	// 	console.log(a, b, c, d)
	//
	// }
}

mainTessokuA56();




// const mainTessokuA56 = () => {
// 	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
// 	const stdins = stdin.split("\n");
// //	const n = Number(stdins[0].trim());
// 	const [n, q] = stdins[0].trim().split(" ").map(Number);
// 	const s = stdins[1].trim();
// //	const as = stdins[0].trim().split(" ");
// //	let as = [];
// 	// 数値にする
// 	const mod = 1000000007n;
// 	const base  = 100n;
//
//
// 	const hundredToNPowers: bigint[] = []
// 	hundredToNPowers[0] = 1n
// 	for(let i = 1; i <= s.length; i++) {
// 		hundredToNPowers[i] = hundredToNPowers[i - 1] * base % mod;
// 	}
//
// 	const fullHashes: bigint[] = []
// 	fullHashes[0] = 0n
// 	for(let i = 1; i <= s.length; i++) {
// 		fullHashes[i] = (fullHashes[i - 1] * base + BigInt(s[i - 1].codePointAt(0))) % mod;
// 	}
//
// 	for(let i = 0; i < q; i++) {
// 		let [a, b, c, d] = stdins[i + 2].trim().split(" ").map(Number);
// 		const hashAB = (fullHashes[b] - fullHashes[a - 1] * hundredToNPowers[b - a + 1] % mod + mod) % mod;
// 		const hashCD = (fullHashes[d] - fullHashes[c - 1] * hundredToNPowers[d - c + 1] % mod + mod) % mod;
// 		if(hashAB === hashCD) {
// 			console.log('Yes');
// 		} else {
// 			console.log('No');
// 		}
// 	}
//
//
// }
//
// mainTessokuA56();
