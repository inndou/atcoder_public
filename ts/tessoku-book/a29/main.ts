
function powModTessokuA29(base: number, exponent: number, mod: number): number{
	console.log(exponent.toString(2))
	const digitMax = exponent.toString(2).length
	let result = 1;
	for(let i = 0; i < digitMax; i++) {
		if(((exponent >> i) & 1) === 1) {
			result = result * base;
			console.log(i, result)
		}
		base = base * base
	}
	// let result = base ** exponent % mod
	return result


}

const mainTessokuA29 = () => {
	const stdin = require("fs").readFileSync("/dev/stdin", "utf8").trim();
	const stdins = stdin.split("\n");
//	const n = Number(stdins[0]);
	const [a, b] = stdins[0].split(" ").map(Number);
//	const as = stdins[0].split(" ");
//	let as = [];
//	for(let i = 0; i < n; i++) {
//		as.push(stdins[0].split(" "));
//	}
	const mod = 1000000007;

	powModTessokuA29(a, b, mod)

	//
	// let b_cur = b;
	// let mul = 0;
	// let rest = 0;
	// let ans = 0;
	//
	//
	//
	// console.log(powerTessokuA29(a, b, mod));
	//
	//
	//
	//
	// // while (true) {
	// // 	b_cur = Math.floor(b_cur / 2);
	// // 	if(b_cur === 0) {
	// // 		break;
	// // 	}
	// // 	mul++;
	// // }
	// // rest = b % (2 ** mul);
	// // console.log(mul);
	// // console.log(rest);
	// //
	// // console.log(ans)
}

function powerTessokuA29(x: number,y: number, mod: number ) {
	let result = 1;
	const loop_max = 30;
	for(let i = 0; i < loop_max; i++) {
		const two_to_i_power = 2 ** i;
		if(y & two_to_i_power) {
			result = (result * x) % mod;
		}
		x = (x * x) % mod;
	}
	return result;
}

mainTessokuA29();
